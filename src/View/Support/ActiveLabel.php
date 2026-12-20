<?php

namespace BoldlyGrow\Starstrux\View\Support;

/**
 * Carries an active item's label up to the navigation component it sits in
 *
 * A parent such as <x-strux::dropdown nav> or <x-strux::mega-menu> shows its active item's label in its trigger, but
 * Blade renders the items (the slot) before the parent's own template. So an active item stores its label here with
 * set(), and the parent reads it with pull(), which also clears it, so a label never carries over to the next
 * component on the page. One slot is enough because each parent pulls at the start of its template.
 */
final class ActiveLabel
{
    private static ?string $label = null;

    public static function set(string $label): void
    {
        self::$label = $label;
    }

    public static function pull(): ?string
    {
        $label = self::$label;
        self::$label = null;

        return $label;
    }
}
