<?php

namespace BoldlyGrow\Starstrux\Flow;

/**
 * One node of a {@see FlowGraph}. Domain-free: the caller maps its records (a condition, a rule, an Okta app) onto a
 * variant, an icon, a tone and badges. Every text field is plain text; it's escaped wherever it's drawn.
 *
 * Variants: `card` (240 × 64, a record), `chip` (200 × 36, a small item such as a condition), `junction` (28 × 28, a
 * join such as "Any Rule"), `group` (a lane holding chips; sized to fit them) and `more` (160 × 36, "And 240 More").
 */
final class FlowNode
{
    public const VARIANTS = ['card', 'chip', 'junction', 'group', 'more'];

    public const TONES = ['neutral', 'primary', 'success', 'warning', 'danger', 'info', 'muted'];

    public const STYLES = ['solid', 'dashed', 'dotted'];

    /**
     * @param  list<array{text: string, tone: string}>  $badges
     */
    public function __construct(
        public readonly string $id,
        public readonly string $label,
        public readonly ?string $sublabel = null,
        public readonly string $variant = 'card',
        public readonly ?string $icon = null,
        public readonly string $tone = 'neutral',
        public readonly array $badges = [],
        public readonly ?string $href = null,
        public readonly ?string $column = null,
        public readonly ?string $parent = null,
        public readonly ?string $meta = null,
        public readonly string $style = 'solid',
        public readonly bool $struck = false,
        public readonly bool $draggable = false,
        public readonly bool $deletable = false,
    ) {}

    /**
     * Build a node from caller input, normalizing what can be normalized and refusing what can't.
     *
     * @param  array<string, mixed>  $options
     */
    public static function make(string $id, string $label, array $options = []): self
    {
        $known = ['sublabel', 'variant', 'icon', 'tone', 'badges', 'href', 'column', 'parent', 'meta', 'style', 'struck', 'draggable', 'deletable'];
        if ($unknown = array_diff(array_keys($options), $known)) {
            throw new InvalidFlowGraph('Unknown flow node option: ' . implode(', ', $unknown) . '.');
        }

        $variant = (string) ($options['variant'] ?? 'card');
        if (! in_array($variant, self::VARIANTS, true)) {
            throw new InvalidFlowGraph("Unknown flow node variant [{$variant}].");
        }
        $style = (string) ($options['style'] ?? 'solid');
        if (! in_array($style, self::STYLES, true)) {
            throw new InvalidFlowGraph("Unknown flow node style [{$style}].");
        }
        $label = self::text($label);
        if ($label === '') {
            throw new InvalidFlowGraph("Flow node [{$id}] needs a label.");
        }

        return new self(
            id: FlowGraph::normalizeId($id),
            label: $label,
            sublabel: self::text($options['sublabel'] ?? null) ?: null,
            variant: $variant,
            icon: self::icon($options['icon'] ?? null),
            tone: self::tone($options['tone'] ?? 'neutral'),
            badges: self::badges($options['badges'] ?? []),
            href: FlowGraph::safeHref($options['href'] ?? null),
            column: isset($options['column']) ? (string) $options['column'] : null,
            parent: isset($options['parent']) ? FlowGraph::normalizeId((string) $options['parent']) : null,
            meta: self::text($options['meta'] ?? null) ?: null,
            style: $style,
            struck: (bool) ($options['struck'] ?? false),
            draggable: (bool) ($options['draggable'] ?? false),
            deletable: (bool) ($options['deletable'] ?? false),
        );
    }

    /** The node's accessible description: its meta sentence, or its label and sublabel. */
    public function description(): string
    {
        return $this->meta ?? trim($this->label . ($this->sublabel ? ', ' . $this->sublabel : ''));
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'label' => $this->label,
            'sublabel' => $this->sublabel,
            'variant' => $this->variant,
            'icon' => $this->icon,
            'tone' => $this->tone,
            'badges' => $this->badges,
            'href' => $this->href,
            'column' => $this->column,
            'parent' => $this->parent,
            'meta' => $this->meta,
            'style' => $this->style,
            'struck' => $this->struck,
            'draggable' => $this->draggable,
            'deletable' => $this->deletable,
        ], fn ($value) => $value !== null && $value !== [] && $value !== false);
    }

    public static function tone(mixed $tone): string
    {
        $tone = (string) $tone;

        return in_array($tone, self::TONES, true) ? $tone : 'neutral';
    }

    /** Plain text on one line: tags aren't stripped (they're escaped when drawn), but control characters are. */
    public static function text(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return trim((string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $value));
    }

    /** A blade-icons name from the Phosphor set (`phosphor-users-three`); anything else is dropped. */
    private static function icon(mixed $icon): ?string
    {
        $icon = (string) $icon;

        return preg_match('/^phosphor-[a-z0-9-]{1,60}$/', $icon) ? $icon : null;
    }

    /**
     * @return list<array{text: string, tone: string}>
     */
    private static function badges(mixed $badges): array
    {
        $out = [];
        foreach ((array) $badges as $badge) {
            $badge = is_array($badge) ? $badge : ['text' => $badge];
            $text = self::text($badge['text'] ?? '');
            if ($text !== '') {
                $out[] = ['text' => $text, 'tone' => self::tone($badge['tone'] ?? 'neutral')];
            }
        }

        return $out;
    }
}
