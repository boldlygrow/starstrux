<?php

use BoldlyGrow\Starstrux\Tests\Support\ThemeColors;

/*
 * <x-strux::chart> reads its colours in JavaScript, off the element, when it draws. A name the theme doesn't define at
 * runtime reads as an empty string, and the series used to draw black. These tests read the script's source for the
 * names it asks for, check each one against the theme, and check every series colour reaches 3:1 on the chart
 * surface in both modes (WCAG 1.4.11, non-text contrast).
 */

function chartScript(): string
{
    return (string) file_get_contents(__DIR__ . '/../resources/views/components/chart/script.blade.php');
}

/**
 * @return list<string>
 */
function chartList(string $const): array
{
    preg_match('~const ' . $const . ' = \[([^\]]*)\]~', chartScript(), $m);
    preg_match_all("~'([\\w-]+)'~", $m[1] ?? '', $names);

    return $names[1];
}

function chartTheme(): ThemeColors
{
    $css = __DIR__ . '/../resources/css';

    return new ThemeColors([
        __DIR__ . '/fixtures/tailwind-colors.css',
        "{$css}/theme-tokens.css",
        "{$css}/theme-light.css",
        "{$css}/theme-dark.css",
        "{$css}/theme-aliases.css",
        "{$css}/theme-filament.css",
        "{$css}/themes/starstrux.css",
        "{$css}/components/chart.css",
    ]);
}

it('reads only runtime theme variables, never a Tailwind --color-* bridge', function () {
    $script = chartScript();

    expect($script)
        ->not->toContain("'--color-")
        ->toContain("this.paint('--' + token)")
        ->toContain("this.paint('--strux-chart-' + token)");
});

it('finds every variable the script reads in the theme, in both modes', function () {
    preg_match_all("~(?:paint|read)\\('(--[\\w-]+)'\\)~", chartScript(), $m);
    $names = [
        ...array_map(fn (string $token): string => '--' . $token, chartList('PALETTE')),
        ...array_map(fn (string $status): string => '--strux-chart-' . $status, chartList('STATUSES')),
        ...array_diff(array_unique($m[1]), ['--font-sans']),
    ];
    $theme = chartTheme();

    expect($names)->not->toBeEmpty();
    foreach (['light', 'dark'] as $mode) {
        foreach ($names as $name) {
            expect($theme->declares($mode, $name))->toBeTrue("{$name} isn't defined in {$mode} mode");
            // and its var() chain ends in a value, not an undefined variable
            expect($theme->resolve($mode, $name))->not->toBe('');
        }
    }
});

it('draws every default series and status colour at 3:1 or more on the chart surface', function (string $mode) {
    $theme = chartTheme();
    $failing = [];
    foreach ([...chartList('PALETTE'), ...array_map(fn ($s) => 'strux-chart-' . $s, chartList('STATUSES'))] as $token) {
        $ratio = $theme->contrast($mode, '--' . $token, '--strux-chart-surface');
        if ($ratio < 3.0) {
            $failing[] = sprintf('%s %.2f', $token, $ratio);
        }
    }

    expect($failing)->toBe([]);
})->with(['light', 'dark']);

it('reaches 3:1 for the chart tokens a page can name, except the pale fills', function (string $mode) {
    $theme = chartTheme();
    $failing = [];
    foreach (['chart-primary', ...array_map(fn (int $i): string => 'chart-' . $i, range(1, 10))] as $token) {
        if ($theme->contrast($mode, '--' . $token, '--strux-chart-surface') < 3.0) {
            $failing[] = $token;
        }
    }

    // chart-1 and chart-2 are light mode's tints for tracks and fills (1.1 and 1.4 on white), recorded as the
    // exception in docs/internal/accessibility-audit.md; the chart never picks them by itself.
    expect($failing)->toBe($mode === 'light' ? ['chart-1', 'chart-2'] : [])
        ->and(array_intersect(chartList('PALETTE'), ['chart-1', 'chart-2']))->toBe([]);
})->with(['light', 'dark']);

it('falls back to the label colour, with a warning, when a variable reads empty', function () {
    expect(chartScript())
        ->toContain("console.warn('[strux-chart] token ' + name + ' is empty")
        ->toContain("return this.read('--strux-chart-label');");
});
