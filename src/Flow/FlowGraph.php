<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * A node-and-edge diagram, described independently of the engine that draws it. `<x-strux::flow>` lays it out with
 * {@see LayeredLayout} and draws it as a static SVG, a List view and (in explore and edit modes) an AlpineFlow canvas.
 *
 *     $graph = FlowGraph::make()
 *         ->column('conditions', 'Conditions')
 *         ->column('rules', 'Rules')
 *         ->node('dept', 'Department is Engineering', ['variant' => 'chip', 'column' => 'conditions', 'icon' => 'phosphor-tag'])
 *         ->node('any', 'Any Rule', ['variant' => 'junction', 'column' => 'rules'])
 *         ->edge('dept', 'any', ['label' => '212 People'])
 *         ->legend('solid', 'Granted by a rule')
 *         ->legend('dashed', 'Draft');
 *
 * IDs are normalized to `[A-Za-z0-9_-]` (64 characters at most) wherever they're given, so callers can use their own
 * keys (`rule:01hq…`) for nodes and edges alike. Nodes and edges keep the caller's order, which the layout uses to
 * break ties, so the same graph always draws the same way.
 */
final class FlowGraph
{
    public const DIRECTIONS = ['lr', 'tb'];

    public const DEFAULT_MAX_NODES = 300;

    public const DEFAULT_MAX_EDGES = 600;

    /** @var array<string, FlowNode> */
    private array $nodes = [];

    /** @var array<string, FlowEdge> */
    private array $edges = [];

    /** @var array<string, array{key: string, title: string}> */
    private array $columns = [];

    /** @var list<array{style: string, tone: string, label: string}> */
    private array $legend = [];

    private function __construct(private string $direction = 'lr') {}

    public static function make(string $direction = 'lr'): self
    {
        return (new self)->direction($direction);
    }

    public function direction(string $direction): self
    {
        if (! in_array($direction, self::DIRECTIONS, true)) {
            throw new InvalidFlowGraph("Unknown flow direction [{$direction}]; use lr or tb.");
        }
        $this->direction = $direction;

        return $this;
    }

    /** A named layer, drawn in the order columns are added: Conditions, Rules, Ruleset, Resource, Grants. */
    public function column(string $key, string $title): self
    {
        $this->columns[$key] = ['key' => $key, 'title' => FlowNode::text($title)];

        return $this;
    }

    /**
     * Add a node. `$options` takes the {@see FlowNode} fields: sublabel, variant, icon, tone, badges (strings or
     * `{text, tone}`), href, column, parent (a group's ID), meta (the sentence the List and screen readers read),
     * style, struck, draggable and deletable.
     *
     * @param  array<string, mixed>  $options
     */
    public function node(string|FlowNode $id, ?string $label = null, array $options = []): self
    {
        $node = $id instanceof FlowNode ? $id : FlowNode::make($id, (string) $label, $options);
        if (isset($this->nodes[$node->id])) {
            throw new InvalidFlowGraph("Duplicate flow node ID [{$node->id}].");
        }
        $this->nodes[$node->id] = $node;

        return $this;
    }

    /**
     * Connect two nodes. `$options`: id (defaults to `e-{source}-{target}`), label, style (solid, dashed, dotted),
     * tone and arrow.
     *
     * @param  array<string, mixed>  $options
     */
    public function edge(string|FlowEdge $source, ?string $target = null, array $options = []): self
    {
        $edge = $source instanceof FlowEdge ? $source : FlowEdge::make($source, (string) $target, $options);
        $id = $edge->id;
        for ($n = 2; isset($this->edges[$id]); $n++) {
            if (isset($options['id'])) {
                throw new InvalidFlowGraph("Duplicate flow edge ID [{$edge->id}].");
            }
            $id = $edge->id . '-' . $n;
        }
        $this->edges[$id] = $id === $edge->id ? $edge : new FlowEdge($id, $edge->source, $edge->target, $edge->label, $edge->style, $edge->tone, $edge->arrow);

        return $this;
    }

    /** Name what a line style (and tone) means, in words: colour is never the only signal. */
    public function legend(string $style, string $label, string $tone = 'neutral'): self
    {
        if (! in_array($style, FlowEdge::STYLES, true)) {
            throw new InvalidFlowGraph("Unknown legend style [{$style}].");
        }
        $this->legend[] = ['style' => $style, 'tone' => FlowNode::tone($tone), 'label' => FlowNode::text($label)];

        return $this;
    }

    /** @return list<FlowNode> */
    public function nodes(): array
    {
        return array_values($this->nodes);
    }

    /** @return list<FlowEdge> */
    public function edges(): array
    {
        return array_values($this->edges);
    }

    /** @return list<array{key: string, title: string}> */
    public function columns(): array
    {
        return array_values($this->columns);
    }

    /** @return list<array{style: string, tone: string, label: string}> */
    public function legendEntries(): array
    {
        return $this->legend;
    }

    public function getDirection(): string
    {
        return $this->direction;
    }

    public function findNode(string $id): ?FlowNode
    {
        return $this->nodes[self::normalizeId($id)] ?? null;
    }

    /** A node that must be there, such as an edge's end once the graph has validated. */
    public function get(string $id): FlowNode
    {
        return $this->findNode($id) ?? throw new InvalidFlowGraph("Flow node [{$id}] isn't in the graph.");
    }

    public function isEmpty(): bool
    {
        return $this->nodes === [];
    }

    /** @return list<FlowNode> the children of a group, in the caller's order */
    public function childrenOf(string $groupId): array
    {
        return array_values(array_filter($this->nodes, fn (FlowNode $node) => $node->parent === $groupId));
    }

    /**
     * Refuse a graph that can't be drawn: an edge to a node that isn't there, a parent that isn't a group, a group
     * inside a group (one level only), or a column nobody declared.
     */
    public function validate(): self
    {
        foreach ($this->edges as $edge) {
            foreach ([$edge->source, $edge->target] as $end) {
                if (! isset($this->nodes[$end])) {
                    throw new InvalidFlowGraph("Flow edge [{$edge->id}] points at a node that isn't in the graph [{$end}].");
                }
            }
        }
        foreach ($this->nodes as $node) {
            if ($node->parent === null) {
                if ($node->column !== null && $this->columns !== [] && ! isset($this->columns[$node->column])) {
                    throw new InvalidFlowGraph("Flow node [{$node->id}] is in a column that isn't declared [{$node->column}].");
                }

                continue;
            }
            $parent = $this->nodes[$node->parent] ?? null;
            if ($parent === null) {
                throw new InvalidFlowGraph("Flow node [{$node->id}] has a parent that isn't in the graph [{$node->parent}].");
            }
            if ($parent->variant !== 'group') {
                throw new InvalidFlowGraph("Flow node [{$node->id}] has a parent that isn't a group [{$node->parent}].");
            }
            if ($parent->parent !== null) {
                throw new InvalidFlowGraph("Flow group [{$parent->id}] is inside another group; groups nest one level only.");
            }
            if ($node->variant === 'group') {
                throw new InvalidFlowGraph("Flow group [{$node->id}] is inside another group; groups nest one level only.");
            }
        }

        return $this;
    }

    /** Throw {@see FlowGraphTooLarge} above the drawing limits (`ui.flow.max_nodes` and `ui.flow.max_edges`). */
    public function assertWithinLimits(?int $maxNodes = null, ?int $maxEdges = null): self
    {
        $maxNodes ??= self::maxNodes();
        $maxEdges ??= self::maxEdges();
        if (count($this->nodes) > $maxNodes || count($this->edges) > $maxEdges) {
            throw new FlowGraphTooLarge(count($this->nodes), count($this->edges), $maxNodes, $maxEdges);
        }

        return $this;
    }

    public static function maxNodes(): int
    {
        return (int) self::config('ui.flow.max_nodes', self::DEFAULT_MAX_NODES);
    }

    public static function maxEdges(): int
    {
        return (int) self::config('ui.flow.max_edges', self::DEFAULT_MAX_EDGES);
    }

    /** Read config when there's an app to read it from: the layout also runs in plain PHP, such as a test script. */
    private static function config(string $key, mixed $default): mixed
    {
        return function_exists('app') && app()->bound('config') ? app('config')->get($key, $default) : $default;
    }

    /**
     * A stable hash of the whole graph, for `wire:key`: re-render a read-only diagram whose graph changed by keying
     * it on this, rather than patching it.
     */
    public function hash(): string
    {
        return substr(hash('sha256', (string) json_encode($this->toArray())), 0, 16);
    }

    /**
     * @return array{direction: string, columns: list<array{key: string, title: string}>, nodes: list<array<string, mixed>>, edges: list<array<string, mixed>>, legend: list<array{style: string, tone: string, label: string}>}
     */
    public function toArray(): array
    {
        return [
            'direction' => $this->direction,
            'columns' => $this->columns(),
            'nodes' => array_map(fn (FlowNode $node) => $node->toArray(), $this->nodes()),
            'edges' => array_map(fn (FlowEdge $edge) => $edge->toArray(), $this->edges()),
            'legend' => $this->legend,
        ];
    }

    /**
     * Rebuild a graph from {@see toArray()}'s shape, such as one kept in a Livewire property. Everything goes through
     * the same normalizing and sanitizing as the builder methods.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $graph = self::make((string) ($data['direction'] ?? 'lr'));
        foreach ((array) ($data['columns'] ?? []) as $column) {
            $graph->column((string) ($column['key'] ?? ''), (string) ($column['title'] ?? ''));
        }
        foreach ((array) ($data['nodes'] ?? []) as $node) {
            $node = (array) $node;
            $id = (string) ($node['id'] ?? '');
            $label = (string) ($node['label'] ?? '');
            unset($node['id'], $node['label']);
            $graph->node($id, $label, $node);
        }
        foreach ((array) ($data['edges'] ?? []) as $edge) {
            $edge = (array) $edge;
            $source = (string) ($edge['source'] ?? '');
            $target = (string) ($edge['target'] ?? '');
            unset($edge['source'], $edge['target']);
            $graph->edge($source, $target, $edge);
        }
        foreach ((array) ($data['legend'] ?? []) as $entry) {
            $graph->legend((string) ($entry['style'] ?? 'solid'), (string) ($entry['label'] ?? ''), (string) ($entry['tone'] ?? 'neutral'));
        }

        return $graph;
    }

    /**
     * Normalize an ID before it becomes a DOM or template ID: anything outside `[A-Za-z0-9_-]` becomes `-`, and an ID
     * longer than 64 characters keeps 55 and a hash of the whole, so two long IDs don't collide.
     */
    public static function normalizeId(string $id): string
    {
        $clean = (string) preg_replace('/[^A-Za-z0-9_-]/', '-', $id);
        if ($clean === '') {
            throw new InvalidFlowGraph('A flow ID is empty.');
        }
        if (strlen($clean) > 64) {
            $clean = substr($clean, 0, 55) . '-' . substr(hash('sha256', $id), 0, 8);
        }

        return $clean;
    }

    /**
     * Keep a link only when it's a path on this site (`/policy/rulesets/…`, `#…`, `?…`) or an absolute URL on the
     * same origin as the request. `javascript:`, `data:`, protocol-relative and foreign URLs are dropped, as is
     * anything with whitespace, control characters or a backslash, which browsers rewrite.
     */
    public static function safeHref(mixed $href): ?string
    {
        if (! is_string($href) || $href === '' || preg_match('/[\x00-\x20\x7F\\\\]/', $href)) {
            return null;
        }
        if ($href[0] === '#' || $href[0] === '?' || ($href[0] === '/' && ($href[1] ?? '') !== '/')) {
            return $href;
        }
        $parts = parse_url($href);
        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }
        $origin = self::origin();
        if ($origin === null) {
            return null;
        }
        $scheme = strtolower($parts['scheme']);
        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

        return in_array($scheme, ['https', 'http'], true)
            && $scheme === $origin['scheme']
            && strtolower($parts['host']) === $origin['host']
            && $port === $origin['port']
            ? $href : null;
    }

    /**
     * The origin links are checked against: the current request's (which is what `route()` builds URLs from), or
     * `app.url` outside a request.
     *
     * @return array{scheme: string, host: string, port: int}|null
     */
    private static function origin(): ?array
    {
        $url = function_exists('app') && app()->bound('request') ? app('request')->getSchemeAndHttpHost() : null;
        if ($url === null || $url === '') {
            $url = (string) self::config('app.url', '');
        }
        $parts = $url ? parse_url($url) : false;
        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'])) {
            return null;
        }
        $scheme = strtolower($parts['scheme']);

        return ['scheme' => $scheme, 'host' => strtolower($parts['host']), 'port' => $parts['port'] ?? ($scheme === 'https' ? 443 : 80)];
    }
}
