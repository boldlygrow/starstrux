{{--
    <x-strux::chart> — A line, area, bar or donut chart in the design system's
    chart colours, drawn by Chart.js on a canvas. Dashboards put it in a card:

        <x-strux::card>
            <x-strux::card.header>
                <x-strux::card.title>Joiners and Leavers</x-strux::card.title>
                <x-strux::card.description>Last 30 days</x-strux::card.description>
            </x-strux::card.header>
            <x-strux::card.body>
                <x-strux::chart
                    type="bar"
                    label="Joiners and leavers per week, last 30 days"
                    :labels="['Oct 14', 'Oct 21', 'Oct 28', 'Nov 4']"
                    :series="[
                        ['name' => 'Joiners', 'data' => [12, 9, 15, 7], 'color' => 'success'],
                        ['name' => 'Leavers', 'data' => [4, 6, 3, 5], 'color' => 'danger'],
                    ]"
                    integer
                />
            </x-strux::card.body>
        </x-strux::card>

    Props
        type        'line' | 'area' | 'bar' | 'donut'                          'line'
        label       string — what the chart shows, for screen readers.         required
                    Name the measure and the period.
        labels      list of strings — the x-axis categories, or the slices     []
                    of a donut
        series      list of ['name' => string, 'data' => list of numbers,      []
                    'color' => token]. A donut takes one series, one value
                    per slice. `color` is a chart token (`chart-primary`,
                    `chart-1` to `chart-10`) or a status (`success`,
                    `warning`, `danger`, `info`); without one, series take
                    the chart palette in order.
        height      int — the chart's height in pixels                         240
        stacked     bool — stack the series (bar and area)                     false
        horizontal  bool — horizontal bars                                     false
        legend      bool|null — show the legend; by default, when there's      null
                    more than one series, and always for a donut
        unit        string — appended to values in tooltips (" users", "%")    ''
        integer     bool — the values are counts: the value axis starts at 0   false
                    and steps in whole numbers, so a short axis reads 0, 1, 2
                    instead of 0, 0.2, 0.4…
        id          string — names the chart for live updates                  auto

    Slots
        default     what the chart says, for assistive tech, instead of the
                    generated data table. Optional.
        empty       shown instead of the chart when there's no data           "No data yet."

    Updating from Livewire
        The chart sits in wire:ignore, so a re-render doesn't redraw it. Send
        new data instead:
        $this->dispatch('strux-chart-update', id: 'joiners', labels: [...], series: [...]);

    Notes
        Chart.js comes from the app, so pages without a chart don't load it:
        the app sets `window.struxChartJs` to a function that resolves the Chart
        class (see docs/components.md › Charts). Without it, the chart's frame
        stays empty and the data table is still read out.
        Chart.js draws on a canvas, injects no stylesheet and doesn't use eval,
        so it runs under the strict CSP. Colours are read from the tokens when
        it draws, and again when the theme switches.
        Status series use the status colours, and a chart's meaning has to
        survive without colour: name every series, and keep the legend on for
        more than one.
--}}
@props([
    'type' => 'line',
    'label',
    'labels' => [],
    'series' => [],
    'height' => 240,
    'stacked' => false,
    'horizontal' => false,
    'legend' => null,
    'unit' => '',
    'integer' => false,
    'id' => null,
])

@php
    $type = in_array($type, ['line', 'area', 'bar', 'donut'], true) ? $type : 'line';
    $id ??= 'chart-' . uniqid();
    $labels = array_values((array) $labels);
    $series = array_values(array_map(fn ($s) => [
        'name' => (string) ($s['name'] ?? ''),
        'data' => array_values(array_map(fn ($v) => is_null($v) ? null : (float) $v, (array) ($s['data'] ?? []))),
        'color' => $s['color'] ?? null,
    ], (array) $series));
    $hasData = collect($series)->contains(fn ($s) => collect($s['data'])->filter(fn ($v) => ! is_null($v))->isNotEmpty());
    $config = [
        'id' => $id,
        'type' => $type,
        'labels' => $labels,
        'series' => $series,
        'stacked' => (bool) $stacked,
        'horizontal' => (bool) $horizontal,
        'legend' => $legend ?? ($type === 'donut' || count($series) > 1),
        'unit' => (string) $unit,
        'integer' => (bool) $integer,
        'height' => (int) $height,
    ];
@endphp

<figure
    data-slot="chart"
    data-chart-id="{{ $id }}"
    @if ($hasData) x-data="struxChart" x-on:strux-chart-update.window="update($event.detail)" wire:ignore @endif
    {{ $attributes->class(['m-0 text-foreground']) }}
>
    {{-- The height is a prop with any value, so it's inline: there's no utility for it --}}
    @if ($hasData)
        <div data-slot="chart-frame" style="height: {{ (int) $height }}px">
            <canvas x-ref="canvas" role="img" aria-label="{{ $label }}"></canvas>
        </div>
        <script type="application/json" x-ref="config">@json($config)</script>

        @if ($slot->isNotEmpty())
            <figcaption class="sr-only">{{ $slot }}</figcaption>
        @else
            <table class="sr-only">
                <caption>{{ $label }}</caption>
                <thead>
                    <tr>
                        <th scope="col">{{ $type === 'donut' ? 'Slice' : 'Category' }}</th>
                        @foreach ($series as $s)
                            <th scope="col">{{ $s['name'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($labels as $i => $category)
                        <tr>
                            <th scope="row">{{ $category }}</th>
                            @foreach ($series as $s)
                                <td>{{ isset($s['data'][$i]) ? rtrim(rtrim(number_format($s['data'][$i], 2), '0'), '.') . $unit : '' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @else
        <div class="flex items-center justify-center text-sm font-normal" style="height: {{ (int) $height }}px" data-slot="chart-empty">
            @isset($empty)
                {{ $empty }}
            @else
                No data yet.
            @endisset
        </div>
    @endif
</figure>

@if ($hasData)
    <x-strux::chart.script />
@endif
