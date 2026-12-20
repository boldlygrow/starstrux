<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * A connection from one {@see FlowNode} to another. `style` carries meaning a reader needs without colour (solid,
 * dashed, dotted), so name each style a graph uses in its legend.
 */
final class FlowEdge
{
    public const STYLES = ['solid', 'dashed', 'dotted'];

    public function __construct(
        public readonly string $id,
        public readonly string $source,
        public readonly string $target,
        public readonly ?string $label = null,
        public readonly string $style = 'solid',
        public readonly string $tone = 'neutral',
        public readonly bool $arrow = true,
    ) {}

    /**
     * @param  array<string, mixed>  $options
     */
    public static function make(string $source, string $target, array $options = []): self
    {
        $known = ['id', 'label', 'style', 'tone', 'arrow'];
        if ($unknown = array_diff(array_keys($options), $known)) {
            throw new InvalidFlowGraph('Unknown flow edge option: ' . implode(', ', $unknown) . '.');
        }
        $style = (string) ($options['style'] ?? 'solid');
        if (! in_array($style, self::STYLES, true)) {
            throw new InvalidFlowGraph("Unknown flow edge style [{$style}].");
        }
        $source = FlowGraph::normalizeId($source);
        $target = FlowGraph::normalizeId($target);

        return new self(
            id: FlowGraph::normalizeId((string) ($options['id'] ?? "e-{$source}-{$target}")),
            source: $source,
            target: $target,
            label: FlowNode::text($options['label'] ?? null) ?: null,
            style: $style,
            tone: FlowNode::tone($options['tone'] ?? 'neutral'),
            arrow: (bool) ($options['arrow'] ?? true),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'source' => $this->source,
            'target' => $this->target,
            'label' => $this->label,
            'style' => $this->style,
            'tone' => $this->tone,
            'arrow' => $this->arrow,
        ], fn ($value) => $value !== null);
    }
}
