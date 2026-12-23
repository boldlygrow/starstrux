{{--
    <x-strux::flow> — A node-and-edge diagram: conditions feeding rules, a group feeding apps, an inheritance chain. PHP
    lays it out (BoldlyGrow\Starstrux\Flow\LayeredLayout) and draws it as a static SVG, with a List view that names every
    node and connection in words. In explore mode (the default) AlpineFlow then takes over the drawing, adding pan,
    zoom, selection and keyboard navigation. Build the graph with BoldlyGrow\Starstrux\Flow\FlowGraph:

        @php
            $graph = \BoldlyGrow\Starstrux\Flow\FlowGraph::make()
                ->column('conditions', 'Conditions')->column('rules', 'Rules')->column('group', 'Group')
                ->node('c1', 'Department is Engineering', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-tag'])
                ->node('any', 'Any Rule', ['variant' => 'junction', 'column' => 'rules'])
                ->node('eng', 'eng-all', ['column' => 'group', 'href' => route('okta.group.show', $group), 'badges' => [['text' => 'Writes All', 'tone' => 'success']]])
                ->edge('c1', 'any', ['label' => '212 People'])
                ->edge('any', 'eng')
                ->legend('solid', 'Granted by a rule');
        @endphp

        <x-strux::flow :graph="$graph" label="How access to eng-all is decided" :height="420" :wire-events="['node-activate' => 'openNode']">
            <x-slot:summary>One rule, 212 people granted, 12 in grace.</x-slot:summary>
            <x-slot:empty>No Rules Yet.</x-slot:empty>
        </x-strux::flow>

    Props
        graph          FlowGraph, or its toArray() shape                                 required
        label          string — names the diagram: its visible caption and the           required
                       image's accessible name. Say what it shows.
        mode           'static' | 'explore' | 'edit' — static is the SVG and the List,   'explore'
                       with no JavaScript; explore adds pan, zoom, selection and
                       keyboard navigation on AlpineFlow, and a Graph | List
                       switch; edit is explore plus moving blocks between lanes.
                       Any other value is read as 'explore'
        wireEvents     array — allow-listed events → Livewire method names on the       []
                       enclosing component. Explore: 'node-activate' (Enter or a
                       click on a node without a link; the method gets the node's
                       ID). Nodes with a link navigate instead. Edit adds
                       'node-reparent' (nodeId, fromGroupId, toGroupId), 'node-delete'
                       (nodeId) and 'node-add' (itemKey, groupId), from dragging,
                       the Delete key, a node's Remove button, the List's Move To…
                       and Remove, and <x-strux::flow.palette>.
        listActions    Closure(FlowNode): ?Htmlable — the page's own controls on each     null
                       List item (edit mode), such as a lane's menu
        height         int — the drawing frame's height in pixels, at least 160;          480
                       the drawing scales down to fit, never up
        id             string — the prefix of the diagram's DOM IDs, normalized like      auto (from the graph)
                       node IDs; by default `flow-` and the graph's hash
        headingLevel   int — the List view's section headings (h2–h6)                     3
        hideLabel      bool — keep the caption for screen readers only, when a card       false
                       title above already says the same

    Slots
        summary        read first, under the caption: what the diagram says in a          optional
                       sentence ("Three rules, 214 people granted, 12 in grace")
        empty          shown instead of the diagram when the graph has no nodes           "Nothing to Show Yet."

    Notes
        The SVG is role="img", named by the caption and described by the summary. The List view is the text
        alternative: one section per column, every node with its badges in words and every connection with its label.
        In explore and edit modes a Graph | List switch shows one at a time (the List by default under 1024 px, and
        the choice is remembered for the browser session); until Alpine starts, and with JavaScript off, both show.
        The canvas sits in wire:ignore and replaces the SVG once AlpineFlow has drawn, at the same scale and place.
        If the engine never loads (window.struxAlpineFlow unset), the SVG stays. A diagram whose graph changes
        re-renders whole: the figure is keyed by the graph's hash.
        Opt-in, page by page: the component includes <x-strux::flow.script /> itself, and nothing loads on pages
        without a diagram. A page whose diagram first arrives in a Livewire update includes
        <x-strux::flow.script /> once in its first render.
        Every node activation also dispatches `strux-flow-node-activate` with {flowId, nodeId} for Alpine listeners.
        Above 300 nodes or 600 edges (ui.flow.max_nodes, ui.flow.max_edges) the diagram isn't drawn: a "Too Large to
        Draw" notice and the full List show instead. Collapse before that, with a `more` node linking to the table.
        Labels are plain text everywhere (escaped in the SVG and the List); a link is kept only when it's a path on
        this site or a same-origin URL. Styling is by class from components/flow.css, in the design tokens, so light
        and dark modes both work; the frame's computed height is the only inline style.
        The [Diagrams](/patterns/diagrams) page (docs/patterns/diagrams.mdx) has the rest: every node and edge option,
        the layout, edit mode with Livewire, the limits, setting AlpineFlow up in the app, the CSP rules and the
        accessibility details.
--}}
@props([
    'graph',
    'label',
    'mode' => 'explore',
    'wireEvents' => [],
    'height' => 480,
    'id' => null,
    'headingLevel' => 3,
    'hideLabel' => false,
    'listActions' => null,
])

@php
    $flow = \BoldlyGrow\Starstrux\Flow\FlowPresenter::make($graph, $id);
    $hasSummary = isset($summary) && $summary->isNotEmpty();
    $describedBy = trim(($hasSummary ? $flow->domId('summary') . ' ' : '') . $flow->domId('desc'));
    $height = max(160, (int) $height);
    $mode = in_array($mode, ['static', 'explore', 'edit'], true) ? $mode : 'explore';
    $interactive = $mode !== 'static' && $flow->drawable();
@endphp

<figure
    data-slot="flow"
    data-flow-id="{{ $flow->id }}"
    data-flow-mode="{{ $mode }}"
    @if ($interactive) x-data="struxFlow" wire:key="{{ $flow->id }}-{{ $flow->graph->hash() }}" @endif
    {{ $attributes->class(['m-0 flex min-w-0 flex-col gap-3 text-default']) }}
>
    <div data-slot="flow-header" class="flex flex-wrap items-start justify-between gap-3">
        <figcaption id="{{ $flow->domId('label') }}" @class(['text-sm font-medium', 'sr-only' => $hideLabel])>{{ $label }}</figcaption>
        @if ($interactive)
            <div data-slot="flow-switch" class="ms-auto" hidden x-bind:hidden="switchHidden">
                <x-strux::button-group aria-label="View">
                    <x-strux::button size="sm" variant="secondary-outline" text="Graph" x-on:click="showGraph" x-bind:aria-pressed="graphPressed" />
                    <x-strux::button size="sm" variant="secondary-outline" text="List" x-on:click="showList" x-bind:aria-pressed="listPressed" />
                </x-strux::button-group>
            </div>
        @endif
    </div>

    @if ($hasSummary)
        <p id="{{ $flow->domId('summary') }}" class="m-0 text-sm font-normal text-subtle">{{ $summary }}</p>
    @endif

    @if ($flow->graph->isEmpty())
        <div data-slot="flow-empty" class="flex items-center justify-center rounded-lg border border-dashed border-base text-sm font-normal text-subtle" style="height: {{ (int) min($height, 200) }}px">
            @isset($empty)
                {{ $empty }}
            @else
                Nothing to Show Yet.
            @endisset
        </div>
    @elseif ($flow->tooLarge)
        <x-strux::card-alert severity="info" role="note" title="Too Large to Draw" data-slot="flow-too-large">
            This diagram has {{ number_format($flow->tooLarge->nodes) }} items and {{ number_format($flow->tooLarge->edges) }} connections, more than the
            {{ number_format($flow->tooLarge->maxNodes) }} items and {{ number_format($flow->tooLarge->maxEdges) }} connections it can draw. The list below has every one.
        </x-strux::card-alert>
        <x-strux::flow.list :flow="$flow" :heading-level="$headingLevel" :mode="$mode" :wire-events="(array) $wireEvents" :actions="$listActions" />
    @else
        @if ($flow->graph->legendEntries() !== [])
            <x-strux::flow.legend :entries="$flow->graph->legendEntries()" />
        @endif

        <div data-slot="flow-graph" @if ($interactive) x-show="graphShown" @endif>
            {{-- The height is a prop with any value, so it's inline: there's no utility for it --}}
            <div data-slot="flow-frame" class="strux-flow-frame" style="height: {{ $height }}px" @if ($interactive) tabindex="-1" @endif>
                <x-strux::flow.svg :flow="$flow" :aria-describedby="$describedBy" :x-show="$interactive ? 'staticShown' : null" />
                @if ($interactive)
                    <div data-flow-canvas-host class="strux-flow-canvas-host" wire:ignore></div>
                    <div class="strux-flow-controls" role="toolbar" aria-label="Diagram Controls" hidden x-bind:hidden="controlsHidden">
                        <x-strux::button size="sm" variant="secondary-outline" icon="phosphor-magnifying-glass-plus" aria-label="Zoom In" x-on:click="zoomIn" />
                        <x-strux::button size="sm" variant="secondary-outline" icon="phosphor-magnifying-glass-minus" aria-label="Zoom Out" x-on:click="zoomOut" />
                        <x-strux::button size="sm" variant="secondary-outline" icon="phosphor-corners-out" aria-label="Fit View" x-on:click="fit" />
                    </div>
                @endif
            </div>
            @if ($interactive)
                <p id="{{ $flow->domId('desc') }}" class="sr-only">Switch to the List view to read every item and connection.</p>
                <p id="{{ $flow->domId('keys') }}" class="sr-only">Tab moves between items. Enter opens one. Escape leaves the diagram.</p>
                <x-strux::flow.canvas :flow="$flow" :config="$flow->canvasConfig($mode, $label, (array) $wireEvents)" />
            @else
                <p id="{{ $flow->domId('desc') }}" class="sr-only">The list below names every item and connection in this diagram.</p>
            @endif
        </div>

        <x-strux::flow.list :flow="$flow" :heading-level="$headingLevel" :mode="$mode" :wire-events="(array) $wireEvents" :actions="$listActions" :x-show="$interactive ? 'listShown' : null" />
    @endif
</figure>

@if ($interactive)
    <x-strux::flow.script />
@endif
