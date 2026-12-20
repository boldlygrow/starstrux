<?php

use BoldlyGrow\Starstrux\Tests\Support\ThemeColors;

/*
 * A theme sets values, never roles (docs/internal/design-spec.md, section 5.3). Core declares the role tokens and the ink
 * neutrals; the theme the app imports after index.css declares the accent ramp and the logo colour. These tests hold
 * the default theme to that split, and to the contrast targets every theme has to keep in both modes.
 */

function themeCssDir(): string
{
    return __DIR__ . '/../resources/css';
}

function defaultTheme(): ThemeColors
{
    $css = themeCssDir();

    return new ThemeColors([
        __DIR__ . '/fixtures/tailwind-colors.css',
        "{$css}/theme-tokens.css",
        "{$css}/theme-light.css",
        "{$css}/theme-dark.css",
        "{$css}/theme-aliases.css",
        "{$css}/themes/starstrux.css",
    ]);
}

it('leaves the accent ramp and the logo colour to the theme', function () {
    expect((string) file_get_contents(themeCssDir() . '/theme-tokens.css'))
        ->not->toMatch('~--color-(accent-\d+|brand)\s*:~');
});

it('declares, in the default theme, every accent step and the logo colour that the CSS reads', function () {
    $theme = (string) file_get_contents(themeCssDir() . '/themes/starstrux.css');
    $read = [];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(themeCssDir(), FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if (str_contains($file->getPathname(), '/themes/')) {
            continue;
        }
        preg_match_all('~var\((--color-(?:accent-\d+|brand(?:-strong|-bright)?))\)~', (string) file_get_contents($file->getPathname()), $m);
        array_push($read, ...$m[1]);
    }

    expect(array_unique($read))->toContain('--color-accent-600', '--color-accent-450', '--color-brand', '--color-brand-strong', '--color-brand-bright');
    foreach (array_unique($read) as $name) {
        expect($theme)->toMatch('~' . preg_quote($name, '~') . '\s*:~');
    }
});

it('imports the default theme after the package in the starter app.css', function () {
    $stub = (string) file_get_contents(__DIR__ . '/../resources/stubs/resources/css/app.css');
    $index = strpos($stub, "starstrux/resources/css/index.css';");
    $theme = strpos($stub, "starstrux/resources/css/themes/starstrux.css';");

    expect($index)->toBeInt()->and($theme)->toBeGreaterThan($index);
});

it('keeps light-mode accent text at 4.5:1 on white', function () {
    expect(defaultTheme()->contrast('light', '--color-accent-600', '--color-white'))->toBeGreaterThanOrEqual(4.5);
});

it('holds the contrast targets every theme has to keep', function (string $mode) {
    $theme = defaultTheme();

    expect($theme->contrast($mode, '--text-default', '--bg-base'))->toBeGreaterThanOrEqual(4.5)
        ->and($theme->contrast($mode, '--text-subtle', '--bg-base'))->toBeGreaterThanOrEqual(7.0)
        ->and($theme->contrast($mode, '--text-subtle', '--bg-subtle'))->toBeGreaterThanOrEqual(7.0)
        ->and($theme->contrast($mode, '--border-control', '--bg-field'))->toBeGreaterThanOrEqual(3.0)
        ->and($theme->contrast($mode, '--border-focus', '--bg-field'))->toBeGreaterThanOrEqual(3.0)
        ->and($theme->contrast($mode, '--primary-foreground', '--primary'))->toBeGreaterThanOrEqual(4.5);
})->with(['light', 'dark']);

it('draws uppercase labels in the subtle grey at 600, at 4.5:1 or more on the card and page (base) and the shell', function (string $mode) {
    $theme = defaultTheme();
    $eyebrow = (string) file_get_contents(themeCssDir() . '/components/eyebrow.css');

    expect($theme->resolve($mode, '--eyebrow'))->toBe($theme->resolve($mode, '--text-subtle'))
        ->and($eyebrow)->toContain('font-weight: var(--font-weight-semibold);');
    foreach (['--bg-base', '--bg-subtle'] as $background) {
        expect($theme->contrast($mode, '--eyebrow', $background))->toBeGreaterThanOrEqual(4.5);
    }
})->with(['light', 'dark']);

describe('text on the accent', function () {
    $css = fn (string $file): string => (string) file_get_contents(__DIR__ . '/../resources/css/' . $file);

    it('defaults to white and @tailwindcss/forms\' own white marks', function () use ($css) {
        $light = $css('theme-light.css');

        expect($light)->toContain('--text-on-accent: var(--color-white);')
            ->toMatch("/--on-accent-check: url\\(\"data:image\\/svg\\+xml,%3csvg viewBox='0 0 16 16' fill='white'/")
            ->toMatch("/--on-accent-dot: url\\(\"data:image\\/svg\\+xml,%3csvg viewBox='0 0 16 16' fill='white'.*%3ccircle cx='8' cy='8' r='3'/")
            ->toMatch("/--on-accent-dash: url\\(\"data:image\\/svg\\+xml,.*stroke='white'.*d='M4 8h8'/")
            ->and($css('theme-tokens.css'))->toContain('--text-color-on-accent: var(--text-on-accent);', '--background-color-on-accent: var(--text-on-accent);');
    });

    it('draws the primary button\'s label, the checked marks and a checked switch\'s knob with it', function () use ($css) {
        expect($css('components/buttons.css'))->toMatch('/\.btn-primary,\s*\.fi-btn\.fi-color-primary:not\(\.fi-outlined\) \{[^}]*color: var\(--text-on-accent\);/')
            ->and($css('components/controls.css'))->toMatch('/input\[type="checkbox"\]:checked \{\s*background-image: var\(--on-accent-check\);/')
            ->toMatch('/input\[type="checkbox"\]:indeterminate \{\s*background-image: var\(--on-accent-dash\);/')
            ->toMatch('/input\[type="radio"\]:checked \{\s*background-image: var\(--on-accent-dot\);/')
            ->and($css('index.css'))->toContain("@import './components/controls.css';")
            ->and($this->render('<x-strux::switch name="scale" label="Scale" />'))->toContain('peer-checked:bg-on-accent');
    });

    it('tints the current nav item at 10% of the accent', function () use ($css) {
        expect($css('components/sidebar-item.css'))->toContain('background-color: color-mix(in oklab, var(--primary) 10%, transparent);');
    });
});

it('keeps every grey neutral, so backgrounds and surfaces never read navy', function () {
    $css = (string) file_get_contents(themeCssDir() . '/theme-tokens.css');
    preg_match_all('/--color-ink(?:-\d+)?: oklch\([\d.]+ ([\d.]+) [\d.]+\);/', $css, $m);

    expect($m[1])->toHaveCount(16)->each->toBe('0.004');
});

it('draws form controls in a neutral grey, whatever the theme\'s ink, with their edge at 3:1 and their text readable', function (string $mode) {
    $theme = defaultTheme();
    $chroma = fn (string $name): float => (float) (preg_match('~oklch\(\s*[\d.]+%?\s+([\d.]+)~', $theme->resolve($mode, $name), $m) ? $m[1] : 1);

    expect($chroma('--border-control'))->toBeLessThanOrEqual(0.01)
        ->and($chroma('--border-control-hover'))->toBeLessThanOrEqual(0.01)
        ->and($chroma('--text-field-subtle'))->toBeLessThanOrEqual(0.01)
        ->and($theme->resolve($mode, '--placeholder'))->toBe($theme->resolve($mode, '--text-field-placeholder'))
        ->and($theme->contrast($mode, '--border-control', '--bg-field'))->toBeGreaterThanOrEqual(3.0)
        ->and($theme->contrast($mode, '--text-field-subtle', '--bg-base'))->toBeGreaterThanOrEqual(4.5)
        ->and($theme->contrast($mode, '--text-field-subtle', '--bg-field'))->toBeGreaterThanOrEqual(4.5);
})->with(['light', 'dark']);
