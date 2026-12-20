{{--
    <x-strux::flow.svg> — Internal: the static drawing <x-strux::flow> renders in every mode, laid out in PHP by
    BoldlyGrow\Starstrux\Flow\LayeredLayout. It's an image to assistive tech (role="img", named by the figure's caption and
    described by its summary); the List view is the text alternative. Every style is a class from components/flow.css.

    Props
        flow        BoldlyGrow\Starstrux\Flow\FlowPresenter                                      required
--}}
@props([
    'flow',
])

@php
    $bounds = $flow->bounds();
@endphp

<svg
    data-flow-static
    class="strux-flow-svg"
    role="img"
    aria-labelledby="{{ $flow->domId('label') }}"
    aria-describedby="{{ $attributes->get('aria-describedby', $flow->domId('desc')) }}"
    width="{{ $bounds['width'] }}"
    height="{{ $bounds['height'] }}"
    viewBox="0 0 {{ $bounds['width'] }} {{ $bounds['height'] }}"
    xmlns="http://www.w3.org/2000/svg"
    {{ $attributes->only(['x-show']) }}
>
    <defs>
        @foreach ($flow->markerTones() as $tone)
            <marker id="{{ $flow->domId('arrow-' . $tone) }}" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse">
                <path d="M0 0 L10 5 L0 10 z" class="strux-flow-marker strux-flow-tone--{{ $tone }}" />
            </marker>
        @endforeach
        @foreach ($flow->icons() as $icon)
            <symbol id="{{ $icon['id'] }}" viewBox="{{ $icon['viewBox'] }}">{!! $icon['contents'] !!}</symbol>
        @endforeach
    </defs>

    @foreach ($flow->columnHeaders() as $header)
        <text x="{{ $header['x'] }}" y="{{ $header['y'] }}" class="strux-flow-column-title">{{ $header['title'] }}</text>
    @endforeach

    {{-- Groups first, so the edges into a lane and the chips inside it paint over its frame --}}
    @foreach ($flow->svgNodes() as $n)
        @if ($n['node']->variant === 'group')
            <g class="strux-flow-node strux-flow-node--group strux-flow-tone--{{ $n['node']->tone }} strux-flow-node--{{ $n['node']->style }}" data-node-id="{{ $n['id'] }}" transform="translate({{ $n['x'] }} {{ $n['y'] }})">
                <title>{{ $n['title'] }}</title>
                <rect class="strux-flow-node-box" width="{{ $n['width'] }}" height="{{ $n['height'] }}" rx="8" />
                @if ($n['icon'])
                    <use href="{{ $n['icon'] }}" x="{{ $n['iconX'] }}" y="{{ $n['iconY'] }}" width="16" height="16" class="strux-flow-node-icon" />
                @endif
                <text x="{{ $n['textX'] }}" y="{{ $n['labelY'] }}" @class(['strux-flow-node-label strux-flow-node-label--group', 'strux-flow-struck' => $n['node']->struck])>{{ $n['label'] }}</text>
                @if ($n['sublabel'])
                    <text x="{{ $n['textX'] }}" y="{{ $n['sublabelY'] }}" class="strux-flow-node-sublabel">{{ $n['sublabel'] }}</text>
                @endif
                @foreach ($n['badges'] as $badge)
                    <rect x="{{ $badge['x'] }}" y="{{ $badge['y'] }}" width="{{ $badge['width'] }}" height="18" rx="4" class="strux-flow-badge strux-flow-tone--{{ $badge['tone'] }}" />
                    <text x="{{ $badge['textX'] }}" y="{{ $badge['textY'] }}" text-anchor="middle" class="strux-flow-badge-text strux-flow-tone--{{ $badge['tone'] }}">{{ $badge['text'] }}</text>
                @endforeach
            </g>
        @endif
    @endforeach

    @foreach ($flow->svgEdges() as $e)
        <g class="strux-flow-edge strux-flow-edge--{{ $e['edge']->style }} strux-flow-tone--{{ $e['edge']->tone }}" data-edge-id="{{ $e['id'] }}" @if ($e['reversed']) data-reversed @endif>
            <title>{{ $e['title'] }}</title>
            <path d="{{ $e['path'] }}" class="strux-flow-edge-line strux-flow-edge--{{ $e['edge']->style }} strux-flow-tone--{{ $e['edge']->tone }}" @if ($e['marker']) marker-end="url(#{{ $e['marker'] }})" @endif />
            @if ($e['label'])
                <rect x="{{ $e['labelX'] - intdiv($e['labelWidth'], 2) }}" y="{{ $e['labelY'] - 9 }}" width="{{ $e['labelWidth'] }}" height="18" rx="4" class="strux-flow-edge-label-box" />
                <text x="{{ $e['labelX'] }}" y="{{ $e['labelY'] + 4 }}" text-anchor="middle" class="strux-flow-edge-label">{{ $e['label'] }}</text>
            @endif
        </g>
    @endforeach

    @foreach ($flow->svgNodes() as $n)
        @continue($n['node']->variant === 'group')
        <g class="strux-flow-node strux-flow-node--{{ $n['node']->variant }} strux-flow-tone--{{ $n['node']->tone }} strux-flow-node--{{ $n['node']->style }}" data-node-id="{{ $n['id'] }}" transform="translate({{ $n['x'] }} {{ $n['y'] }})">
            <title>{{ $n['title'] }}</title>
            @if ($n['node']->variant === 'junction')
                <circle class="strux-flow-node-box" cx="{{ intdiv($n['width'], 2) }}" cy="{{ intdiv($n['height'], 2) }}" r="{{ intdiv($n['width'], 2) - 1 }}" />
            @else
                <rect class="strux-flow-node-box" width="{{ $n['width'] }}" height="{{ $n['height'] }}" rx="{{ $n['node']->variant === 'chip' ? 6 : 8 }}" />
                @if (! in_array($n['node']->variant, ['more'], true))
                    <rect class="strux-flow-node-accent" width="3" height="{{ $n['height'] - 16 }}" x="0" y="8" rx="1.5" />
                @endif
            @endif
            @if ($n['icon'])
                <use href="{{ $n['icon'] }}" x="{{ $n['iconX'] }}" y="{{ $n['iconY'] }}" width="16" height="16" class="strux-flow-node-icon" />
            @endif
            <text x="{{ $n['textX'] }}" y="{{ $n['labelY'] }}" text-anchor="{{ $n['anchor'] }}" @class(['strux-flow-node-label', 'strux-flow-struck' => $n['node']->struck])>{{ $n['label'] }}</text>
            @if ($n['sublabel'])
                <text x="{{ $n['textX'] }}" y="{{ $n['sublabelY'] }}" class="strux-flow-node-sublabel">{{ $n['sublabel'] }}</text>
            @endif
            @foreach ($n['badges'] as $badge)
                <rect x="{{ $badge['x'] }}" y="{{ $badge['y'] }}" width="{{ $badge['width'] }}" height="18" rx="4" class="strux-flow-badge strux-flow-tone--{{ $badge['tone'] }}" />
                <text x="{{ $badge['textX'] }}" y="{{ $badge['textY'] }}" text-anchor="middle" class="strux-flow-badge-text strux-flow-tone--{{ $badge['tone'] }}">{{ $badge['text'] }}</text>
            @endforeach
        </g>
    @endforeach
</svg>
