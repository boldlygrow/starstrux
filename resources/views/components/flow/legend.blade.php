{{--
    <x-strux::flow.legend> — What each line style in a diagram means, in words. <x-strux::flow> renders it whenever the
    graph has legend entries; it also stands alone beside a diagram drawn some other way.

        <x-strux::flow.legend :entries="[
            ['style' => 'solid', 'label' => 'Granted by a rule'],
            ['style' => 'dashed', 'label' => 'Draft, staged or would'],
            ['style' => 'dotted', 'tone' => 'warning', 'label' => 'Nothing on record explains it'],
        ]" />

    Props
        entries     list of ['style' => solid|dashed|dotted, 'label' => string,          []
                    'tone' => neutral|primary|success|warning|danger|info|muted]

    Notes
        Each entry draws a short sample of the line, in the edge's tone, then its label: the label is what carries the
        meaning, so colour and line style are never the only signal (WCAG 1.4.1). The samples are decorative; screen
        readers hear "Dashed line:" (and so on) before the label. An entry with no label is skipped.
        In <x-strux::flow>, the List repeats the meaning on every dashed or dotted connection ("Leads to: Any Rule (1
        Person, Draft)"), matching the legend by style and tone, then by style alone.
--}}
@props([
    'entries' => [],
])

@php
    $entries = array_values(array_filter(array_map(fn ($e) => [
        'style' => in_array($e['style'] ?? 'solid', \BoldlyGrow\Starstrux\Flow\FlowEdge::STYLES, true) ? $e['style'] : 'solid',
        'tone' => \BoldlyGrow\Starstrux\Flow\FlowNode::tone($e['tone'] ?? 'neutral'),
        'label' => \BoldlyGrow\Starstrux\Flow\FlowNode::text($e['label'] ?? ''),
    ], (array) $entries), fn ($e) => $e['label'] !== ''));
@endphp

@if ($entries !== [])
    <ul data-slot="flow-legend" {{ $attributes->class(['m-0 flex list-none flex-wrap items-center gap-x-5 gap-y-1.5 p-0 text-xs font-normal text-subtle']) }}>
        @foreach ($entries as $entry)
            <li class="inline-flex items-center gap-2">
                <svg class="strux-flow-legend-sample" width="28" height="8" viewBox="0 0 28 8" aria-hidden="true" focusable="false">
                    <line x1="1" y1="4" x2="27" y2="4" class="strux-flow-edge-line strux-flow-edge--{{ $entry['style'] }} strux-flow-tone--{{ $entry['tone'] }}" />
                </svg>
                <span><span class="sr-only">{{ ucfirst($entry['style']) }} line: </span>{{ $entry['label'] }}</span>
            </li>
        @endforeach
    </ul>
@endif
