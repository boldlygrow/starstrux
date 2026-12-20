<?php

use BoldlyGrow\Starstrux\Tests\Support\ThemeColors;

/*
 * The badge on an active pill nav item is a solid chip in the pill's text colour with accent text, which keeps 4.5:1
 * in both modes; a translucent tint on the accent didn't.
 */

it('gives the active pill\'s badge a solid chip with accent text', function () {
    $html = $this->render('<x-strux::navs><x-strux::navs.item href="/inbox" :badge="12" active>Inbox</x-strux::navs.item></x-strux::navs>');

    expect($html)->toContain('bg-primary-foreground text-primary')->not->toContain('bg-primary-foreground/20');
});

it('keeps that pair at 4.5:1 in both modes', function (string $mode) {
    $css = __DIR__ . '/../../resources/css';
    $theme = new ThemeColors([__DIR__ . '/../fixtures/tailwind-colors.css', "{$css}/theme-tokens.css", "{$css}/theme-light.css", "{$css}/theme-dark.css", "{$css}/theme-aliases.css", "{$css}/themes/starstrux.css"]);

    expect($theme->contrast($mode, '--primary', '--primary-foreground'))->toBeGreaterThanOrEqual(4.5);
})->with(['light', 'dark']);
