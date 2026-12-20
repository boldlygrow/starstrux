<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * A deterministic layered (Sugiyama-style) layout with orthogonal edge routing, in plain PHP. The same graph always
 * gives the same layout: ties are broken by the caller's order, never by hash order, so layouts can be snapshot-tested.
 *
 *  1. Break cycles: a depth-first walk in input order reverses back edges (they're listed in `reversed`).
 *  2. Assign layers: a node's column wins; otherwise the longest path from a source. Empty layers are dropped.
 *  3. Order within layers: a barycenter heuristic, four sweeps (down, up, down, up).
 *  4. Place nodes at fixed sizes per variant; a group fits its children, stacked.
 *  5. Route edges as orthogonal steps with 8 px rounded corners, from the source's trailing side to the target's
 *     leading side, labelled at the middle segment, which is what AlpineFlow's `smoothstep` edges look like.
 *  6. Truncate labels to fit their node (about 7.2 px a character at 14 px).
 */
final class LayeredLayout
{
    /** @var array<string, array{int, int}> width × height per variant */
    public const SIZES = [
        'card' => [240, 64],
        'chip' => [200, 36],
        'junction' => [28, 28],
        'more' => [160, 36],
        'group' => [240, 64],
    ];

    public const MARGIN = 16;

    public const COLUMN_HEADER = 32;

    public const GROUP_PADDING = 12;

    public const GROUP_HEADER = 48;

    public const GROUP_GAP = 8;

    public const CORNER = 8;

    public const LABEL_CHAR = 7.2;

    public const SUBLABEL_CHAR = 6.4;

    /** @var array<string, FlowNode> */
    private array $nodes = [];

    /** @var array<string, list<FlowNode>> */
    private array $children = [];

    /** @var array<string, list<string>> top-level successors in the acyclic layering graph */
    private array $succ = [];

    /** @var array<string, list<string>> */
    private array $pred = [];

    /** @var list<string> */
    private array $reversed = [];

    /** @var array<string, string> which end of its edge a label sits by: source or target */
    private array $labelSides = [];

    private function __construct(private readonly FlowGraph $graph) {}

    public static function for(FlowGraph $graph): FlowLayout
    {
        $graph->validate()->assertWithinLimits();

        return (new self($graph))->run();
    }

    private function run(): FlowLayout
    {
        $lr = $this->graph->getDirection() === 'lr';
        $layerGap = $lr ? 96 : 72;
        $nodeGap = $lr ? 16 : 24;

        foreach ($this->graph->nodes() as $node) {
            $this->nodes[$node->id] = $node;
            if ($node->parent !== null) {
                $this->children[$node->parent][] = $node;
            }
        }
        $top = array_values(array_filter($this->nodes, fn (FlowNode $n) => $n->parent === null));
        $topIds = array_map(fn (FlowNode $n) => $n->id, $top);

        $this->breakCycles($topIds);
        [$layers, $layerKeys] = $this->assignLayers($topIds);
        $layers = $this->orderLayers($layers);

        $sizes = [];
        foreach ($top as $node) {
            $sizes[$node->id] = $this->size($node);
        }

        // Place layers along the main axis, and nodes across it, each layer centred on the longest stack
        $hasHeaders = $lr && $this->graph->columns() !== [];
        $crossStart = self::MARGIN + ($hasHeaders ? self::COLUMN_HEADER : 0);
        $stacks = [];
        $thickness = [];
        foreach ($layers as $l => $ids) {
            $stacks[$l] = array_sum(array_map(fn ($id) => $lr ? $sizes[$id][1] : $sizes[$id][0], $ids)) + $nodeGap * max(0, count($ids) - 1);
            $thickness[$l] = max([0, ...array_map(fn ($id) => $lr ? $sizes[$id][0] : $sizes[$id][1], $ids)]);
        }
        $longest = $stacks === [] ? 0 : max($stacks);

        // Edge labels sit on their own stub: beside the source, or beside the target when one source has several
        // labelled edges. The gap after a layer widens to fit the longest label on either side of it.
        $layerOf = [];
        foreach ($layers as $l => $ids) {
            foreach ($ids as $id) {
                $layerOf[$id] = $l;
            }
        }
        $labelled = [];
        foreach ($this->graph->edges() as $edge) {
            if ($edge->label !== null) {
                $labelled[$edge->source] = ($labelled[$edge->source] ?? 0) + 1;
            }
        }
        $srcSpace = array_fill(0, count($layers), 0);
        $tgtSpace = array_fill(0, count($layers), 0);
        $this->labelSides = [];
        foreach ($this->graph->edges() as $edge) {
            if ($edge->label === null) {
                continue;
            }
            $side = ($labelled[$edge->source] ?? 0) > 1 ? 'target' : 'source';
            $this->labelSides[$edge->id] = $side;
            $ls = $layerOf[$this->owner($edge->source)];
            $lt = $layerOf[$this->owner($edge->target)];
            if ($lt <= $ls) {
                continue;
            }
            $space = ($lr ? self::edgeLabelWidth($edge->label) : 18) + 16;
            if ($side === 'source') {
                $srcSpace[$ls] = max($srcSpace[$ls], $space);
            } else {
                $tgtSpace[$lt] = max($tgtSpace[$lt], $space);
            }
        }
        $gapAfter = [];
        foreach ($layers as $l => $ids) {
            $gapAfter[$l] = max($layerGap, $srcSpace[$l] + ($tgtSpace[$l + 1] ?? 0) + 48);
        }

        $boxes = [];
        $layerBoxes = [];
        $layerEnd = [];
        $main = self::MARGIN;
        foreach ($layers as $l => $ids) {
            $cross = $crossStart + intdiv($longest - $stacks[$l], 2);
            foreach ($ids as $id) {
                [$w, $h] = $sizes[$id];
                $boxes[$id] = $lr
                    ? ['x' => $main + intdiv($thickness[$l] - $w, 2), 'y' => $cross, 'width' => $w, 'height' => $h, 'layer' => $l]
                    : ['x' => $cross, 'y' => $main + intdiv($thickness[$l] - $h, 2), 'width' => $w, 'height' => $h, 'layer' => $l];
                $cross += ($lr ? $h : $w) + $nodeGap;
            }
            $key = $layerKeys[$l];
            $layerBoxes[] = [
                'title' => $key !== null ? $this->columnTitle($key) : null,
                'key' => $key,
                'x' => $lr ? $main : self::MARGIN,
                'y' => $lr ? self::MARGIN : $main,
                'width' => $lr ? $thickness[$l] : $longest,
                'height' => $lr ? $longest + ($hasHeaders ? self::COLUMN_HEADER : 0) : $thickness[$l],
            ];
            $layerEnd[$l] = $main + $thickness[$l];
            $main += $thickness[$l] + $gapAfter[$l];
        }

        // Where each layer's outgoing edges turn: past the source-side labels, halfway across what's left of the gap
        $bus = [];
        foreach ($layers as $l => $ids) {
            $bus[$l] = $layerEnd[$l] + $srcSpace[$l] + intdiv($gapAfter[$l] - $srcSpace[$l] - ($tgtSpace[$l + 1] ?? 0), 2);
        }

        // A group's children stack inside it, below its header
        foreach ($this->children as $groupId => $kids) {
            $group = $boxes[$groupId];
            $y = $group['y'] + self::GROUP_HEADER;
            foreach ($kids as $kid) {
                [$w, $h] = self::SIZES[$kid->variant];
                $boxes[$kid->id] = ['x' => $group['x'] + self::GROUP_PADDING, 'y' => $y, 'width' => $w, 'height' => $h, 'layer' => $group['layer']];
                $y += $h + self::GROUP_GAP;
            }
        }

        $edges = [];
        $maxX = 0;
        $maxY = 0;
        foreach ($boxes as $box) {
            $maxX = max($maxX, $box['x'] + $box['width']);
            $maxY = max($maxY, $box['y'] + $box['height']);
        }
        foreach ($this->graph->edges() as $edge) {
            $turn = $bus[$layerOf[$this->owner($edge->source)]];
            $labelWidth = $edge->label === null ? 0 : self::edgeLabelWidth($edge->label);
            [$edges[$edge->id], $extentX, $extentY] = $this->route($boxes[$edge->source], $boxes[$edge->target], $lr, $turn, $this->labelSides[$edge->id] ?? 'source', $labelWidth);
            $maxX = max($maxX, $extentX);
            $maxY = max($maxY, $extentY);
        }

        $order = [];
        foreach ($layers as $ids) {
            foreach ($ids as $id) {
                $order[] = $id;
                foreach ($this->children[$id] ?? [] as $kid) {
                    $order[] = $kid->id;
                }
            }
        }

        $labels = [];
        foreach ($this->nodes as $node) {
            $labels[$node->id] = $this->labels($node, $boxes[$node->id]['width']);
        }

        return new FlowLayout(
            nodes: $boxes,
            edges: $edges,
            bounds: ['width' => $maxX + self::MARGIN, 'height' => $maxY + self::MARGIN],
            reversed: $this->reversed,
            order: $order,
            layers: $layerBoxes,
            labels: $labels,
        );
    }

    /** The node that stands for an ID in the layering graph: a child is laid out with its group. */
    private function owner(string $id): string
    {
        return $this->nodes[$id]->parent ?? $id;
    }

    /**
     * @param  list<string>  $topIds
     */
    private function breakCycles(array $topIds): void
    {
        $out = array_fill_keys($topIds, []);
        foreach ($this->graph->edges() as $edge) {
            $u = $this->owner($edge->source);
            $v = $this->owner($edge->target);
            if ($u !== $v) {
                $out[$u][] = [$v, $edge->id];
            }
        }

        $state = [];
        $back = [];
        foreach ($topIds as $start) {
            if (isset($state[$start])) {
                continue;
            }
            // Iterative depth-first walk: [node, next out-edge index]
            $stack = [[$start, 0]];
            $state[$start] = 1;
            while ($stack !== []) {
                $top = count($stack) - 1;
                [$u, $i] = $stack[$top];
                if ($i >= count($out[$u])) {
                    $state[$u] = 2;
                    array_pop($stack);

                    continue;
                }
                $stack[$top][1]++;
                [$v, $edgeId] = $out[$u][$i];
                if (($state[$v] ?? 0) === 1) {
                    $back[$edgeId] = true;
                } elseif (! isset($state[$v])) {
                    $state[$v] = 1;
                    $stack[] = [$v, 0];
                }
            }
        }

        $this->succ = array_fill_keys($topIds, []);
        $this->pred = array_fill_keys($topIds, []);
        foreach ($this->graph->edges() as $edge) {
            $u = $this->owner($edge->source);
            $v = $this->owner($edge->target);
            if ($u === $v) {
                continue;
            }
            if (isset($back[$edge->id])) {
                $this->reversed[] = $edge->id;
                [$u, $v] = [$v, $u];
            }
            if (! in_array($v, $this->succ[$u], true)) {
                $this->succ[$u][] = $v;
                $this->pred[$v][] = $u;
            }
        }
    }

    /**
     * @param  list<string>  $topIds
     *
     * @return array{list<list<string>>, array<int, ?string>}
     */
    private function assignLayers(array $topIds): array
    {
        $columnIndex = [];
        foreach ($this->graph->columns() as $i => $column) {
            $columnIndex[$column['key']] = $i;
        }

        // Kahn's algorithm in input order gives a topological order with stable ties
        $indegree = [];
        foreach ($topIds as $id) {
            $indegree[$id] = count($this->pred[$id]);
        }
        $queue = array_values(array_filter($topIds, fn ($id) => $indegree[$id] === 0));
        $sorted = [];
        while ($queue !== []) {
            $id = array_shift($queue);
            $sorted[] = $id;
            foreach ($this->succ[$id] as $next) {
                if (--$indegree[$next] === 0) {
                    $queue[] = $next;
                }
            }
        }

        $layer = [];
        foreach ($sorted as $id) {
            $column = $this->nodes[$id]->column;
            if ($column !== null && isset($columnIndex[$column])) {
                $layer[$id] = $columnIndex[$column];

                continue;
            }
            $layer[$id] = 0;
            foreach ($this->pred[$id] as $p) {
                $layer[$id] = max($layer[$id], $layer[$p] + 1);
            }
        }

        // Drop empty layers, keeping each layer's column for its header
        $used = array_values(array_unique($layer));
        sort($used);
        $remap = array_flip($used);
        $layers = array_fill(0, count($used), []);
        $keys = array_fill(0, count($used), null);
        $columnKeys = array_flip($columnIndex);
        foreach ($topIds as $id) {
            $l = $remap[$layer[$id]];
            $layers[$l][] = $id;
            $keys[$l] ??= $columnKeys[$layer[$id]] ?? null;
        }

        return [$layers, $keys];
    }

    /**
     * @param  list<list<string>>  $layers
     *
     * @return list<list<string>>
     */
    private function orderLayers(array $layers): array
    {
        $layerOf = [];
        foreach ($layers as $l => $ids) {
            foreach ($ids as $id) {
                $layerOf[$id] = $l;
            }
        }
        $count = count($layers);

        foreach (['down', 'up', 'down', 'up'] as $sweep) {
            $range = $sweep === 'down' ? range(1, $count - 1) : range($count - 2, 0);
            if ($count < 2) {
                break;
            }
            foreach ($range as $l) {
                $position = [];
                foreach ($layers as $ids) {
                    foreach ($ids as $i => $id) {
                        $position[$id] = ($i + 0.5) / count($ids);
                    }
                }
                $scored = [];
                foreach ($layers[$l] as $i => $id) {
                    $neighbours = array_filter(
                        $sweep === 'down' ? $this->pred[$id] : $this->succ[$id],
                        fn ($n) => $sweep === 'down' ? $layerOf[$n] < $l : $layerOf[$n] > $l,
                    );
                    $score = $neighbours === []
                        ? $position[$id]
                        : array_sum(array_map(fn ($n) => $position[$n], $neighbours)) / count($neighbours);
                    $scored[] = [$score, $i, $id];
                }
                usort($scored, fn ($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
                $layers[$l] = array_map(fn ($s) => $s[2], $scored);
            }
        }

        return $layers;
    }

    /** @return array{int, int} */
    private function size(FlowNode $node): array
    {
        if ($node->variant !== 'group' || empty($this->children[$node->id])) {
            return self::SIZES[$node->variant];
        }
        $kids = $this->children[$node->id];
        $width = max(array_map(fn (FlowNode $k) => self::SIZES[$k->variant][0], $kids)) + 2 * self::GROUP_PADDING;
        $height = self::GROUP_HEADER + array_sum(array_map(fn (FlowNode $k) => self::SIZES[$k->variant][1], $kids))
            + self::GROUP_GAP * (count($kids) - 1) + self::GROUP_PADDING;

        return [max($width, self::SIZES['group'][0]), $height];
    }

    private function columnTitle(string $key): ?string
    {
        foreach ($this->graph->columns() as $column) {
            if ($column['key'] === $key) {
                return $column['title'];
            }
        }

        return null;
    }

    /**
     * @param  array{x: int, y: int, width: int, height: int, layer: int}  $s
     * @param  array{x: int, y: int, width: int, height: int, layer: int}  $t
     *
     * @return array{array{path: string, labelX: int, labelY: int, labelSide: string}, int, int}
     */
    private function route(array $s, array $t, bool $lr, int $turn, string $side, int $labelWidth): array
    {
        if ($lr) {
            $sx = $s['x'] + $s['width'];
            $sy = $s['y'] + intdiv($s['height'], 2);
            $tx = $t['x'];
            $ty = $t['y'] + intdiv($t['height'], 2);
            if ($tx >= $sx + 16) {
                $mid = min(max($turn, $sx + 8), $tx - 8);
                $points = [[$sx, $sy], [$mid, $sy], [$mid, $ty], [$tx, $ty]];
                $label = $side === 'source'
                    ? [$sx + 8 + intdiv($labelWidth, 2), $sy]
                    : [$tx - 12 - intdiv($labelWidth, 2), $ty];
                $placed = $side;
            } else {
                // Backward (a reversed cycle edge, or a column that runs against the flow): around underneath
                $detour = max($s['y'] + $s['height'], $t['y'] + $t['height']) + 24;
                $points = [[$sx, $sy], [$sx + 16, $sy], [$sx + 16, $detour], [$tx - 16, $detour], [$tx - 16, $ty], [$tx, $ty]];
                $label = [intdiv($sx + $tx, 2), $detour];
            }
        } else {
            $sx = $s['x'] + intdiv($s['width'], 2);
            $sy = $s['y'] + $s['height'];
            $tx = $t['x'] + intdiv($t['width'], 2);
            $ty = $t['y'];
            if ($ty >= $sy + 16) {
                $mid = min(max($turn, $sy + 8), $ty - 8);
                $points = [[$sx, $sy], [$sx, $mid], [$tx, $mid], [$tx, $ty]];
                $label = $side === 'source' ? [$sx, $sy + 17] : [$tx, $ty - 21];
                $placed = $side;
            } else {
                $detour = max($s['x'] + $s['width'], $t['x'] + $t['width']) + 24;
                $points = [[$sx, $sy], [$sx, $sy + 16], [$detour, $sy + 16], [$detour, $ty - 16], [$tx, $ty - 16], [$tx, $ty]];
                $label = [$detour, intdiv($sy + $ty, 2)];
            }
        }

        $maxX = max(array_map(fn ($p) => $p[0], $points));
        $maxY = max(array_map(fn ($p) => $p[1], $points));

        return [['path' => self::roundedPath($points), 'labelX' => $label[0], 'labelY' => $label[1], 'labelSide' => $placed ?? 'middle'], $maxX, $maxY];
    }

    /**
     * An SVG path through orthogonal points, with each corner rounded by up to {@see CORNER} pixels.
     *
     * @param  list<array{int, int}>  $points
     */
    public static function roundedPath(array $points): string
    {
        // Drop repeated and collinear points, so a straight edge is one line
        $clean = [$points[0]];
        foreach (array_slice($points, 1) as $p) {
            if ($p === end($clean)) {
                continue;
            }
            $n = count($clean);
            if ($n >= 2 && (($clean[$n - 2][0] === $clean[$n - 1][0] && $clean[$n - 1][0] === $p[0]) || ($clean[$n - 2][1] === $clean[$n - 1][1] && $clean[$n - 1][1] === $p[1]))) {
                $clean[$n - 1] = $p;

                continue;
            }
            $clean[] = $p;
        }
        $points = $clean;
        $d = 'M' . $points[0][0] . ' ' . $points[0][1];
        $last = count($points) - 1;
        for ($i = 1; $i < $last; $i++) {
            [$px, $py] = $points[$i - 1];
            [$cx, $cy] = $points[$i];
            [$nx, $ny] = $points[$i + 1];
            $in = abs($cx - $px) + abs($cy - $py);
            $outLen = abs($nx - $cx) + abs($ny - $cy);
            $r = (int) min(self::CORNER, intdiv($in, 2), intdiv($outLen, 2));
            if ($r === 0 || ($px === $cx && $cx === $nx) || ($py === $cy && $cy === $ny)) {
                $d .= ' L' . $cx . ' ' . $cy;

                continue;
            }
            $ax = $cx - $r * ($cx <=> $px);
            $ay = $cy - $r * ($cy <=> $py);
            $bx = $cx + $r * ($nx <=> $cx);
            $by = $cy + $r * ($ny <=> $cy);
            $d .= ' L' . $ax . ' ' . $ay . ' Q' . $cx . ' ' . $cy . ' ' . $bx . ' ' . $by;
        }
        $d .= ' L' . $points[$last][0] . ' ' . $points[$last][1];

        return $d;
    }

    /**
     * @return array{label: string, sublabel: ?string}
     */
    private function labels(FlowNode $node, int $width): array
    {
        $iconSpace = $node->icon !== null ? 24 : 0;
        $available = match ($node->variant) {
            'junction' => 140,
            'chip' => $width - 20 - $iconSpace - $this->badgeWidth($node),
            'group' => $width - 2 * self::GROUP_PADDING - $iconSpace - $this->badgeWidth($node),
            default => $width - 24 - $iconSpace,
        };

        return [
            'label' => self::truncate($node->label, $available, self::LABEL_CHAR),
            'sublabel' => $node->sublabel === null ? null : self::truncate($node->sublabel, $available - ($node->variant === 'card' ? $this->badgeWidth($node) : 0), self::SUBLABEL_CHAR),
        ];
    }

    /** The width the badges take on a node's line, as {@see FlowPresenter} draws them. */
    public function badgeWidth(FlowNode $node): int
    {
        $width = 0;
        foreach ($node->badges as $badge) {
            $width += self::badgeTextWidth($badge['text']) + 4;
        }

        return $width;
    }

    /** An edge label's box width, as drawn (labels longer than 260 px are truncated). */
    public static function edgeLabelWidth(string $label): int
    {
        return self::badgeTextWidth(self::truncate($label, 260, 6.2));
    }

    public static function badgeTextWidth(string $text): int
    {
        return (int) ceil(mb_strlen($text) * 6.2) + 12;
    }

    /** Fit text into a width, at a given width per character, with an ellipsis when it doesn't fit. */
    public static function truncate(string $text, int|float $width, float $perChar): string
    {
        $fits = max(1, (int) floor($width / $perChar));
        if (mb_strlen($text) <= $fits) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, max(1, $fits - 1))) . '…';
    }
}
