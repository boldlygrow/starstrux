<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * Where {@see LayeredLayout} put everything. Computed once in PHP and used by both the static SVG and the canvas, so
 * the two never disagree and the browser never lays the graph out again. Coordinates are absolute pixels from the
 * top-left of the diagram, children of a group included.
 */
final class FlowLayout
{
    /**
     * @param  array<string, array{x: int, y: int, width: int, height: int, layer: int}>           $nodes
     * @param  array<string, array{path: string, labelX: int, labelY: int, labelSide: string}>     $edges
     * @param  array{width: int, height: int}                                                      $bounds
     * @param  list<string>                                                                        $reversed  edges drawn against a cycle (the arrow still points at the edge's target)
     * @param  list<string>                                                                        $order     node IDs in reading order: layer by layer, top to bottom, a group's children after it
     * @param  list<array{title: ?string, key: ?string, x: int, y: int, width: int, height: int}>  $layers
     * @param  array<string, array{label: string, sublabel: ?string}>                              $labels    labels truncated to fit their node
     */
    public function __construct(
        public readonly array $nodes,
        public readonly array $edges,
        public readonly array $bounds,
        public readonly array $reversed,
        public readonly array $order,
        public readonly array $layers,
        public readonly array $labels,
    ) {}

    /** @return array{x: int, y: int, width: int, height: int, layer: int}|null */
    public function node(string $id): ?array
    {
        return $this->nodes[$id] ?? null;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'nodes' => $this->nodes,
            'edges' => $this->edges,
            'bounds' => $this->bounds,
            'reversed' => $this->reversed,
            'order' => $this->order,
            'layers' => $this->layers,
            'labels' => $this->labels,
        ];
    }
}
