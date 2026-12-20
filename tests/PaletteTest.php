<?php

/*
 * Starstrux redraws Tailwind's greens, blues and purples at the hues chosen on 2026-12-19 (green 168, blue 257,
 * purple 303), every step from 50 to 950, in theme-tokens.css, so every component, badge and chart that names them
 * follows. Each step keeps Tailwind's luminance; the generator (the ledger entry) checked that, and axe the result.
 */

it('redefines every step of the green, blue and purple ramps at their hues', function (string $name, float $hue) {
    $css = (string) file_get_contents(__DIR__ . '/../resources/css/theme-tokens.css');
    preg_match_all("/--color-{$name}-(\\d+): oklch\\([\\d.]+ ([\\d.]+) ([\\d.]+)\\);/", $css, $m, PREG_SET_ORDER);

    expect(array_map(fn ($x) => (int) $x[1], $m))->toBe([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950])
        ->and(array_unique(array_map(fn ($x) => (float) $x[3], $m)))->toBe([$hue]);
})->with([
    'emerald' => ['emerald', 168.0],
    'green' => ['green', 168.0],
    'sky' => ['sky', 257.0],
    'blue' => ['blue', 257.0],
    'violet' => ['violet', 303.0],
    'purple' => ['purple', 303.0],
]);

it('draws the primary sidebar\'s current link from the blue tokens, not hex', function () {
    $css = (string) file_get_contents(__DIR__ . '/../resources/css/components/sidebar-primary.css');

    expect($css)->toContain('linear-gradient(135deg, var(--color-sky-400) 0%, var(--color-blue-600) 100%)')
        ->not->toMatch('/#(?:38bdf8|2563eb|0ea5e9|1d4ed8|0369a1|1e3a8a)/i');
});
