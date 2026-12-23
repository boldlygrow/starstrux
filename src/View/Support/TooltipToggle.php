<?php

namespace BoldlyGrow\Starstrux\View\Support;

/**
 * Ties a tooltip, or a popover, to the element that opens it, in the rendered HTML of its slot
 *
 * <x-strux::tooltip> opens from focusin and mouseenter on its wrapper, so the trigger needs no hook of its own, but a
 * screen reader only hears the tooltip when the trigger points at it. describe() puts aria-describedby on the first
 * element in the slot that can take focus (a link with an href, a button, a form control, <summary>, anything with a
 * non-negative tabindex) that isn't disabled; when there's none, on the first disabled control, so a screen reader
 * still reads why it's off. An element already named by the same words (an icon-only button whose aria-label is its
 * tooltip) is left alone: the tooltip is its name, and describing it too would read the words twice.
 *
 * <x-strux::popover> uses addTo() to put its toggle attributes on the <button> its trigger slot brings.
 */
final class TooltipToggle
{
    /** An opening tag, with attribute values that may hold `>` inside their quotes */
    private const TAG = '~<([a-z][\w-]*)((?:\s+[^\s=>/"\']+(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>"\']+))?)*)\s*/?>~i';

    /**
     * A stable id for a tooltip or popover: the same words around the same markup get the same id on every render,
     * so a Livewire morph keeps the trigger and its bubble paired (never uniqid())
     */
    public static function id(string $prefix, string ...$parts): string
    {
        return $prefix . '-' . substr(hash('xxh3', implode("\0", $parts)), 0, 10);
    }

    /** The HTML with its trigger described by the tooltip `$id`, or unchanged when nothing in it can be described */
    public static function describe(string $html, string $id, string $text): string
    {
        $tags = self::tags($html);
        $target = null;
        foreach ($tags as $tag) {
            if (self::focusable($tag['name'], $tag['attributes'])) {
                $target = $tag;
                break;
            }
        }
        $target ??= array_values(array_filter($tags, fn (array $tag) => self::disabledControl($tag['name'], $tag['attributes'])))[0] ?? null;

        if ($target === null || self::namedBy($target['attributes'], $text)) {
            return $html;
        }

        if (preg_match('~\saria-describedby\s*=\s*(["\'])(.*?)\1~is', $target['tag'], $existing)) {
            $marked = str_replace($existing[0], ' aria-describedby="' . trim($existing[2] . ' ' . e($id)) . '"', $target['tag']);
        } else {
            $marked = self::withAttributes($target['tag'], 'aria-describedby="' . e($id) . '"');
        }

        return substr($html, 0, $target['offset']) . $marked . substr($html, $target['offset'] + strlen($target['tag']));
    }

    /**
     * Whether the HTML holds a tab. A tab list may own only tabs, so a tab's bubble stays out of the accessibility
     * tree: the tab is named by its label already, and aria-describedby still reads a bubble that's hidden
     */
    public static function wrapsTab(string $html): bool
    {
        foreach (self::tags($html) as $tag) {
            if (preg_match('~\srole\s*=\s*(["\'])tab\1~i', $tag['attributes'])) {
                return true;
            }
        }

        return false;
    }

    /**
     * The HTML with `$attributes` (already escaped, `name="value"` pairs) added to its first focusable element when
     * that's a <button>, or null when it has none (the caller wraps the content in a button of its own)
     */
    public static function addTo(string $html, string $attributes): ?string
    {
        foreach (self::tags($html) as $tag) {
            if (! self::focusable($tag['name'], $tag['attributes'])) {
                continue;
            }
            if ($tag['name'] !== 'button') {
                return null;
            }

            return substr($html, 0, $tag['offset']) . self::withAttributes($tag['tag'], $attributes) . substr($html, $tag['offset'] + strlen($tag['tag']));
        }

        return null;
    }

    /** @return list<array{tag: string, offset: int, name: string, attributes: string}> */
    private static function tags(string $html): array
    {
        if (! preg_match_all(self::TAG, $html, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            return [];
        }

        return array_map(fn (array $m) => [
            'tag' => $m[0][0],
            'offset' => $m[0][1],
            'name' => strtolower($m[1][0]),
            'attributes' => $m[2][0],
        ], $matches);
    }

    private static function withAttributes(string $tag, string $attributes): string
    {
        return preg_replace_callback('~\s*(/?)>$~', fn (array $end) => ' ' . $attributes . $end[1] . '>', $tag, 1);
    }

    private static function namedBy(string $attributes, string $text): bool
    {
        if (! preg_match('~\saria-label\s*=\s*(["\'])(.*?)\1~is', $attributes, $label)) {
            return false;
        }
        $squash = fn (string $s) => mb_strtolower(trim(preg_replace('~\s+~u', ' ', $s)));

        return $squash(html_entity_decode($label[2], ENT_QUOTES | ENT_HTML5)) === $squash($text);
    }

    private static function disabledControl(string $name, string $attributes): bool
    {
        return in_array($name, ['button', 'input', 'select', 'textarea'], true)
            && (bool) preg_match('~\sdisabled(?=[\s=]|$)~i', $attributes);
    }

    private static function focusable(string $name, string $attributes): bool
    {
        if (preg_match('~\sdisabled(?=[\s=]|$)~i', $attributes)) {
            return false;
        }
        if (preg_match('~\stabindex\s*=\s*["\']?(-?\d+)~i', $attributes, $tabindex)) {
            return (int) $tabindex[1] >= 0;
        }

        return match ($name) {
            'a' => (bool) preg_match('~\shref\s*=~i', $attributes),
            'input' => ! preg_match('~\stype\s*=\s*["\']?hidden~i', $attributes),
            'button', 'select', 'textarea', 'summary' => true,
            default => false,
        };
    }
}
