<?php

namespace BoldlyGrow\Starstrux\View\Support;

/**
 * The page header's main action, as its `primary` slot renders it, made compact for a narrow title row
 *
 * On a narrow title row <x-strux::page-header> shows its main action as its icon alone, the same square as the "…" it
 * joins, with the label as its accessible name and in a tooltip. That works for one <x-strux::button> with an icon
 * and words: label() finds the words, and named() gives the button its label as `aria-label`, so the label names it
 * whether the words show or not, and the tooltip (the same words) doesn't describe it a second time. Anything else
 * (no icon, an icon-only button, several buttons, a button with a tooltip of its own) has no label here, and the
 * header shows it at the small size with its words instead.
 */
final class HeaderAction
{
    /** The opening tag of a Starstrux button: a <button> or <a> whose class holds `btn` */
    private const BUTTON = '~<(?:button|a)\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*?\sclass\s*=\s*"[^"]*\bbtn\b[^"]*"(?:[^>"\']|"[^"]*"|\'[^\']*\')*>~i';

    /** The words of the slot's one button with an icon, or null when the slot isn't one such button */
    public static function label(string $html): ?string
    {
        if (preg_match_all(self::BUTTON, $html, $buttons) !== 1
            || str_contains($buttons[0][0], 'btn-icon-only')
            || ! str_contains($html, '<svg')
            || preg_match('~role\s*=\s*["\']tooltip|<script\b~i', $html)) {
            return null;
        }
        if (preg_match('~\saria-label\s*=\s*"([^"]*)"~i', $buttons[0][0], $named)) {
            $words = html_entity_decode($named[1], ENT_QUOTES | ENT_HTML5);
        } else {
            $words = html_entity_decode(strip_tags((string) preg_replace('~<svg\b.*?</svg>~is', ' ', $html)), ENT_QUOTES | ENT_HTML5);
        }
        $words = trim((string) preg_replace('~\s+~u', ' ', $words));

        return $words === '' ? null : $words;
    }

    /** The slot's HTML with its button named by `$label`, unless it has an `aria-label` already */
    public static function named(string $html, string $label): string
    {
        if (! preg_match(self::BUTTON, $html, $button, PREG_OFFSET_CAPTURE) || preg_match('~\saria-label\s*=~i', $button[0][0])) {
            return $html;
        }
        $tag = (string) preg_replace('~\s*>$~', ' aria-label="' . e($label) . '">', $button[0][0], 1);

        return substr($html, 0, $button[0][1]) . $tag . substr($html, $button[0][1] + strlen($button[0][0]));
    }
}
