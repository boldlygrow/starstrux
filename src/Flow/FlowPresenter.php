<?php

namespace BoldlyGrow\Starstrux\Flow;

use Throwable;

/**
 * Turns a {@see FlowGraph} and its {@see FlowLayout} into what `<x-strux::flow>` draws: positioned SVG parts, the List
 * view's sections, and the icons and arrow markers the drawing needs. Pure PHP, so the drawing can be tested without a
 * browser; the Blade views only place what this returns.
 */
final class FlowPresenter
{
    public readonly ?FlowLayout $layout;

    public readonly ?FlowGraphTooLarge $tooLarge;

    /** @var array<string, list<FlowEdge>> */
    private array $outgoing = [];

    /** @var array<string, list<FlowEdge>> */
    private array $incoming = [];

    private function __construct(public readonly FlowGraph $graph, public readonly string $id)
    {
        try {
            $this->layout = $graph->isEmpty() ? null : LayeredLayout::for($graph);
            $this->tooLarge = null;
        } catch (FlowGraphTooLarge $e) {
            $graph->validate();
            $this->layout = null;
            $this->tooLarge = $e;
        }
        foreach ($graph->edges() as $edge) {
            $this->outgoing[$edge->source][] = $edge;
            $this->incoming[$edge->target][] = $edge;
        }
    }

    /**
     * @param  FlowGraph|array<string, mixed>  $graph
     */
    public static function make(FlowGraph|array $graph, ?string $id = null): self
    {
        $graph = $graph instanceof FlowGraph ? $graph : FlowGraph::fromArray($graph);

        return new self($graph, FlowGraph::normalizeId($id ?? 'flow-' . $graph->hash()));
    }

    public function domId(string $suffix): string
    {
        return $this->id . '-' . $suffix;
    }

    public function drawable(): bool
    {
        return $this->layout !== null;
    }

    /** @return array{width: int, height: int} */
    public function bounds(): array
    {
        return $this->layout->bounds ?? ['width' => 0, 'height' => 0];
    }

    /**
     * Column headers drawn across the top of a left-to-right diagram.
     *
     * @return list<array{title: string, x: int, y: int}>
     */
    public function columnHeaders(): array
    {
        if ($this->layout === null || $this->graph->getDirection() !== 'lr') {
            return [];
        }
        $headers = [];
        foreach ($this->layout->layers as $layer) {
            if ($layer['title'] !== null && $layer['title'] !== '') {
                $headers[] = ['title' => $layer['title'], 'x' => $layer['x'], 'y' => $layer['y'] + 14];
            }
        }

        return $headers;
    }

    /**
     * The nodes in reading order, with everything the SVG places: box, truncated labels, the icon's position and
     * each badge's box. Groups come before their children so children paint on top.
     *
     * @return list<array<string, mixed>>
     */
    public function svgNodes(): array
    {
        if ($this->layout === null) {
            return [];
        }
        $out = [];
        foreach ($this->layout->order as $id) {
            $node = $this->graph->get($id);
            $box = $this->layout->nodes[$id];
            $labels = $this->layout->labels[$id];
            $w = $box['width'];
            $h = $box['height'];
            $hasIcon = $node->icon !== null && $this->iconContents($node->icon) !== null;
            $textX = match ($node->variant) {
                'chip' => $hasIcon ? 32 : 10,
                'more' => (int) ($w / 2),
                'junction' => (int) ($w / 2),
                default => $hasIcon ? 36 : 12,
            };
            $labelY = match ($node->variant) {
                'chip', 'more' => (int) ($h / 2) + 5,
                'junction' => $h + 16,
                'group' => 20,
                default => $labels['sublabel'] !== null || $node->badges !== [] ? 26 : (int) ($h / 2) + 5,
            };
            $sublabelY = match ($node->variant) {
                'group' => 37,
                default => 46,
            };

            // Badges sit at the right end of a chip's line, a group's header, and a card's second line
            $badges = [];
            $right = $w - ($node->variant === 'chip' ? 8 : 12);
            $badgeY = match ($node->variant) {
                'chip' => 9,
                'group' => 7,
                default => 33,
            };
            foreach (array_reverse($node->badges) as $badge) {
                $bw = LayeredLayout::badgeTextWidth($badge['text']);
                $right -= $bw;
                $badges[] = ['text' => $badge['text'], 'tone' => $badge['tone'], 'x' => $right, 'y' => $badgeY, 'width' => $bw, 'textX' => $right + (int) ($bw / 2), 'textY' => $badgeY + 13];
                $right -= 4;
            }

            $out[] = [
                'id' => $id,
                'node' => $node,
                'x' => $box['x'],
                'y' => $box['y'],
                'width' => $w,
                'height' => $h,
                'label' => $labels['label'],
                'sublabel' => in_array($node->variant, ['card', 'group'], true) ? $labels['sublabel'] : null,
                'textX' => $textX,
                'labelY' => $labelY,
                'sublabelY' => $sublabelY,
                'anchor' => in_array($node->variant, ['junction', 'more'], true) ? 'middle' : 'start',
                'icon' => $hasIcon ? $this->iconRef($node->icon) : null,
                'iconX' => $node->variant === 'chip' ? 10 : 12,
                'iconY' => match ($node->variant) {
                    'chip' => 10,
                    'group' => 8,
                    default => (int) (($labelY - 13)),
                },
                'badges' => array_reverse($badges),
                'title' => $this->title($node),
            ];
        }

        return $out;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function svgEdges(): array
    {
        if ($this->layout === null) {
            return [];
        }
        $out = [];
        foreach ($this->graph->edges() as $edge) {
            $route = $this->layout->edges[$edge->id];
            $label = $edge->label === null ? null : LayeredLayout::truncate($edge->label, 260, 6.2);
            $out[] = [
                'id' => $edge->id,
                'edge' => $edge,
                'path' => $route['path'],
                'label' => $label,
                'labelX' => $route['labelX'],
                'labelY' => $route['labelY'],
                'labelWidth' => $label === null ? 0 : LayeredLayout::badgeTextWidth($label),
                'marker' => $edge->arrow ? $this->domId('arrow-' . $edge->tone) : null,
                'reversed' => in_array($edge->id, $this->layout->reversed, true),
                'title' => $this->edgeSentence($edge),
            ];
        }

        return $out;
    }

    /** Events a page may map to Livewire methods, per mode. */
    public const WIRE_EVENTS = [
        'explore' => ['node-activate'],
        'edit' => ['node-activate', 'node-reparent', 'node-delete', 'node-add'],
    ];

    /**
     * What each edit-mode event's Livewire method is called with
     */
    public const EDIT_SIGNATURES = [
        'node-reparent' => '(string $nodeId, ?string $fromGroupId, ?string $toGroupId)',
        'node-delete' => '(string $nodeId)',
        'node-add' => '(string $itemKey, ?string $groupId)',
    ];

    /**
     * Keep the allow-listed events whose method is a plain PHP method name.
     *
     * @param  array<string, mixed>  $wireEvents
     *
     * @return array<string, string>
     */
    public static function wireEvents(array $wireEvents, string $mode): array
    {
        $allowed = self::WIRE_EVENTS[$mode] ?? [];
        $out = [];
        foreach ($wireEvents as $event => $method) {
            if (in_array($event, $allowed, true) && is_string($method) && preg_match('/^[A-Za-z_][A-Za-z0-9_]{0,63}$/', $method)) {
                $out[$event] = $method;
            }
        }

        return $out;
    }

    /**
     * The variants the graph uses, each of which needs a node template.
     *
     * @return list<string>
     */
    public function variants(): array
    {
        return array_values(array_unique(array_map(fn (FlowNode $n) => $n->variant, $this->graph->nodes())));
    }

    /**
     * What AlpineFlow's `flowCanvas` receives, through the `$struxFlowConfig` magic. Built from scratch here, never from
     * caller input, so `labelHtml`, `style` and stray classes can't reach the canvas. Positions are the PHP layout's
     * (children relative to their group), so the canvas draws exactly where the SVG did, and the script sets the
     * first viewport to match the SVG's scale.
     *
     * @param  array<string, mixed>  $wireEvents
     *
     * @return array<string, mixed>
     */
    public function canvasConfig(string $mode, string $label, array $wireEvents = []): array
    {
        if ($this->layout === null) {
            return [];
        }
        $lr = $this->graph->getDirection() === 'lr';
        $edit = $mode === 'edit';
        $wire = self::wireEvents($wireEvents, $mode);

        $nodes = [];
        foreach ($this->layout->order as $id) {
            $node = $this->graph->get($id);
            $box = $this->layout->nodes[$id];
            $position = ['x' => $box['x'], 'y' => $box['y']];
            if ($node->parent !== null) {
                $parent = $this->layout->nodes[$node->parent];
                $position = ['x' => $box['x'] - $parent['x'], 'y' => $box['y'] - $parent['y']];
            }
            $labels = $this->layout->labels[$id];
            $nodes[] = array_filter([
                'id' => $id,
                'type' => $node->variant,
                'position' => $position,
                'dimensions' => ['width' => $box['width'], 'height' => $box['height']],
                'fixedDimensions' => true,
                'parentId' => $node->parent,
                'class' => $this->nodeClasses($node),
                'sourcePosition' => $lr ? 'right' : 'bottom',
                'targetPosition' => $lr ? 'left' : 'top',
                'draggable' => $edit && $node->draggable,
                'deletable' => $edit && $node->deletable,
                'selectable' => true,
                'connectable' => false,
                'ariaLabel' => $this->title($node),
                'data' => array_filter([
                    'label' => $labels['label'],
                    'sublabel' => in_array($node->variant, ['card', 'group'], true) ? $labels['sublabel'] : null,
                    'title' => $this->title($node),
                    'iconRef' => $node->icon !== null && $this->iconContents($node->icon) !== null ? $this->iconRef($node->icon) : null,
                    'badges' => array_map(fn ($b) => ['text' => $b['text'], 'toneClass' => 'strux-flow-tone--' . $b['tone']], $node->badges),
                    'href' => $node->href,
                    'struck' => $node->struck,
                    'deletable' => $edit && $node->deletable ? true : null,
                    'removeLabel' => $edit && $node->deletable ? 'Remove ' . $node->label : null,
                ], fn ($value) => $value !== null),
            ], fn ($value) => $value !== null);
        }

        $edges = [];
        foreach ($this->graph->edges() as $edge) {
            // Labels sit on the same stub as in the SVG: AlpineFlow's labelStart and labelEnd, a pixel offset along
            // the path; a backward edge's label stays in the middle of its detour
            $edgeLabel = $edge->label === null ? null : LayeredLayout::truncate($edge->label, 260, 6.2);
            $side = $this->layout->edges[$edge->id]['labelSide'];
            $offset = $edgeLabel === null ? 0 : intdiv(LayeredLayout::badgeTextWidth($edgeLabel), 2);
            $edges[] = array_filter([
                'id' => $edge->id,
                'source' => $edge->source,
                'target' => $edge->target,
                'type' => 'smoothstep',
                'label' => $side === 'middle' ? $edgeLabel : null,
                'labelStart' => $side === 'source' ? $edgeLabel : null,
                'labelStartOffset' => $side === 'source' && $edgeLabel !== null ? 8 + $offset : null,
                'labelEnd' => $side === 'target' ? $edgeLabel : null,
                'labelEndOffset' => $side === 'target' && $edgeLabel !== null ? 12 + $offset : null,
                'class' => 'strux-flow-cedge strux-flow-edge--' . $edge->style . ' strux-flow-tone--' . $edge->tone,
                'markerEnd' => $edge->arrow ? ['type' => 'arrowclosed', 'color' => 'var(--strux-flow-edge-' . $edge->tone . ')', 'width' => 14, 'height' => 14] : null,
                'focusable' => false,
                'selectable' => false,
            ], fn ($value) => $value !== null);
        }

        $nodeTypes = [];
        foreach ($this->variants() as $variant) {
            $nodeTypes[$variant] = '#' . $this->domId('node-' . $variant);
        }

        $blocked = ['delete' => null, 'copy' => null, 'paste' => null, 'cut' => null, 'undo' => null, 'redo' => null];

        return [
            'id' => $this->id,
            'mode' => $mode,
            'bounds' => $this->layout->bounds,
            'nodes' => $nodes,
            'edges' => $edges,
            'nodeTypes' => $nodeTypes,
            'ariaLabel' => FlowNode::text($label),
            'fitViewOnInit' => false,
            'minZoom' => 0.2,
            'maxZoom' => 2,
            'background' => 'dots',
            'nodesConnectable' => false,
            'edgesFocusable' => false,
            'edgesSelectable' => false,
            'edgesReconnectable' => false,
            'elevateNodesOnSelect' => false,
            // Arrow keys never move a node: in edit mode the keyboard path is the List's Move To… menu
            'keyboardShortcuts' => $blocked + ['moveNodes' => null],
            // struxFlow calls these itself, so AlpineFlow's own bridge stays unused: a move between lanes is a hit test
            // on drag end (AlpineFlow only reparents top-level nodes), and nothing deletes or adds on its own
            'wireEvents' => [],
            'activate' => $wire['node-activate'] ?? null,
            'edit' => $edit ? array_filter([
                'reparent' => $wire['node-reparent'] ?? null,
                'delete' => $wire['node-delete'] ?? null,
                'add' => $wire['node-add'] ?? null,
            ]) : null,
        ];
    }

    /**
     * The lanes (group nodes) a block can move to or be added to, by ID, in reading order
     *
     * @return array<string, string>
     */
    public function lanes(): array
    {
        $order = $this->layout !== null ? $this->layout->order : array_map(fn (FlowNode $n) => $n->id, $this->graph->nodes());
        $lanes = [];
        foreach ($order as $id) {
            $node = $this->graph->get($id);
            if ($node->variant === 'group') {
                $lanes[$id] = $node->label;
            }
        }

        return $lanes;
    }

    /** The classes a canvas node carries: its variant, tone and line style, as the SVG's. */
    private function nodeClasses(FlowNode $node): string
    {
        return implode(' ', array_filter([
            'strux-flow-cnode',
            'strux-flow-cnode--' . $node->variant,
            'strux-flow-tone--' . $node->tone,
            'strux-flow-node--' . $node->style,
            $node->struck ? 'strux-flow-cnode--struck' : null,
        ]));
    }

    /** @return list<string> the tones that need an arrow marker */
    public function markerTones(): array
    {
        $tones = [];
        foreach ($this->graph->edges() as $edge) {
            if ($edge->arrow) {
                $tones[$edge->tone] = true;
            }
        }

        return array_keys($tones);
    }

    /**
     * Each Phosphor icon the graph uses, once, as a `<symbol>`'s ID, view box and inner markup.
     *
     * @return list<array{id: string, viewBox: string, contents: string}>
     */
    public function icons(): array
    {
        $out = [];
        foreach ($this->graph->nodes() as $node) {
            if ($node->icon === null || isset($out[$node->icon])) {
                continue;
            }
            $contents = $this->iconContents($node->icon);
            if ($contents !== null) {
                $out[$node->icon] = ['id' => $this->iconRef($node->icon, false), 'viewBox' => $contents[0], 'contents' => $contents[1]];
            }
        }

        return array_values($out);
    }

    public function iconRef(string $icon, bool $hash = true): string
    {
        return ($hash ? '#' : '') . $this->domId('icon-' . substr($icon, strlen('phosphor-')));
    }

    /**
     * The List view: one section per column (or one section when the graph has none), each item a top-level node in
     * reading order, with its connections in words and a group's children nested.
     *
     * @return list<array{title: ?string, items: list<array<string, mixed>>}>
     */
    public function listSections(): array
    {
        $order = $this->layout !== null ? $this->layout->order : array_map(fn (FlowNode $n) => $n->id, $this->graph->nodes());
        $columns = $this->graph->columns();
        $sections = [];
        foreach ($columns as $column) {
            $sections[$column['key']] = ['title' => $column['title'], 'items' => []];
        }
        $loose = ['title' => $columns === [] ? null : 'Other', 'items' => []];

        foreach ($order as $id) {
            $node = $this->graph->get($id);
            if ($node->parent !== null) {
                continue;
            }
            $item = $this->listItem($node);
            $item['children'] = array_map(fn (FlowNode $kid) => $this->listItem($kid), $this->childrenInOrder($node->id, $order));
            if ($node->column !== null && isset($sections[$node->column])) {
                $sections[$node->column]['items'][] = $item;
            } else {
                $loose['items'][] = $item;
            }
        }
        $sections = array_values(array_filter($sections, fn ($s) => $s['items'] !== []));
        if ($loose['items'] !== []) {
            $sections[] = $loose;
        }

        return $sections;
    }

    /** The node's text alternative: its label, sublabel, badges and meta, for `<title>` and the canvas tooltip. */
    public function title(FlowNode $node): string
    {
        $parts = [$node->label];
        if ($node->sublabel !== null) {
            $parts[] = $node->sublabel;
        }
        foreach ($node->badges as $badge) {
            $parts[] = $badge['text'];
        }
        if ($node->meta !== null) {
            $parts[] = $node->meta;
        }

        return implode(' · ', $parts);
    }

    /** "Department is Engineering leads to Any Rule: 212 People (Draft)". */
    public function edgeSentence(FlowEdge $edge): string
    {
        $source = $this->graph->get($edge->source)->label;
        $target = $this->graph->get($edge->target)->label;
        $sentence = $source . ' leads to ' . $target;
        if ($edge->label !== null) {
            $sentence .= ': ' . $edge->label;
        }
        if (($meaning = $this->legendFor($edge)) !== null) {
            $sentence .= ' (' . $meaning . ')';
        }

        return $sentence;
    }

    /**
     * What a dashed or dotted edge means, from the legend, when the legend says. Solid is the plain meaning, so it
     * isn't repeated on every connection.
     */
    public function legendFor(FlowEdge $edge): ?string
    {
        if ($edge->style === 'solid') {
            return null;
        }
        $byStyle = null;
        foreach ($this->graph->legendEntries() as $entry) {
            if ($entry['style'] === $edge->style && $entry['tone'] === $edge->tone) {
                return $entry['label'];
            }
            if ($entry['style'] === $edge->style && $byStyle === null) {
                $byStyle = $entry['label'];
            }
        }

        return $byStyle;
    }

    /**
     * @param  list<string>  $order
     *
     * @return list<FlowNode>
     */
    private function childrenInOrder(string $groupId, array $order): array
    {
        $kids = $this->graph->childrenOf($groupId);
        usort($kids, fn (FlowNode $a, FlowNode $b) => array_search($a->id, $order, true) <=> array_search($b->id, $order, true));

        return $kids;
    }

    /** @return array<string, mixed> */
    private function listItem(FlowNode $node): array
    {
        $connection = function (FlowEdge $edge, string $other): array {
            return [
                'label' => $this->graph->get($other)->label,
                'edge' => $edge->label,
                'meaning' => $this->legendFor($edge),
            ];
        };

        return [
            'id' => $node->id,
            'node' => $node,
            'leadsTo' => array_map(fn (FlowEdge $e) => $connection($e, $e->target), $this->outgoing[$node->id] ?? []),
            'comesFrom' => array_map(fn (FlowEdge $e) => $connection($e, $e->source), $this->incoming[$node->id] ?? []),
            'children' => [],
        ];
    }

    /** @return array{string, string}|null view box and inner markup */
    private function iconContents(string $icon): ?array
    {
        static $cache = [];
        if (array_key_exists($icon, $cache)) {
            return $cache[$icon];
        }
        try {
            $svg = function_exists('svg') ? svg($icon)->contents() : '';
        } catch (Throwable) {
            $svg = '';
        }
        if (! preg_match('/<svg\b([^>]*)>(.*)<\/svg>/s', $svg, $m)) {
            return $cache[$icon] = null;
        }
        $viewBox = preg_match('/viewBox="([0-9 .-]+)"/', $m[1], $vb) ? $vb[1] : '0 0 256 256';

        return $cache[$icon] = [$viewBox, trim($m[2])];
    }
}
