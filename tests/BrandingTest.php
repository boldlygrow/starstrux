<?php

use BoldlyGrow\Starstrux\Tests\Support\ThemeColors;
use BoldlyGrow\Starstrux\Theme\Branding;
use BoldlyGrow\Starstrux\Theme\Ramp;

/*
 * Per-publisher and per-organization colours (config/starstrux.php `theme` and `organizations`). The ramp generator
 * keeps every step at the default accent's luminance, so a generated theme keeps every contrast target the default
 * keeps; these tests hold it to that across the hue circle and for awkward brand colours.
 */

/**
 * The default theme with generated `:root` and `.dark` rules after it, the way <x-strux::theme.style> layers them on a
 * page
 */
function themedWith(array $vars, array $dark = []): ThemeColors
{
    $css = __DIR__ . '/../resources/css';
    $file = tempnam(sys_get_temp_dir(), 'strux-theme-');
    file_put_contents($file, Branding::rules($vars, $dark) ?? '');

    try {
        return new ThemeColors([
            __DIR__ . '/fixtures/tailwind-colors.css',
            "{$css}/theme-tokens.css",
            "{$css}/theme-light.css",
            "{$css}/theme-dark.css",
            "{$css}/theme-aliases.css",
            "{$css}/themes/starstrux.css",
            $file,
        ]);
    } finally {
        unlink($file);
    }
}

describe('Ramp', function () {
    it('reproduces the default accent at its own hue', function () {
        $ramp = Ramp::atHue(Ramp::DEFAULT[600][2]);

        foreach (Ramp::DEFAULT as $step => [$L, $C]) {
            expect(abs($ramp[$step][0] - $L))->toBeLessThan(0.006, "step {$step} lightness")
                ->and(abs($ramp[$step][1] - $C))->toBeLessThan(0.006, "step {$step} chroma");
        }
    });

    it('keeps every step\'s contrast with white at any hue', function (float $hue) {
        $ramp = Ramp::atHue($hue);

        foreach (Ramp::DEFAULT as $step => $default) {
            expect(abs(Ramp::contrast($ramp[$step], '#ffffff') - Ramp::contrast($default, '#ffffff')))
                ->toBeLessThan(0.08, "step {$step} at {$hue}°");
        }
    })->with(range(0, 345, 15));

    it('converts hex to OKLCH and back', function (string $hex) {
        expect(Ramp::hex(Ramp::hexToOklch($hex)))->toBe(strtoupper($hex));
    })->with(['#b002ed', '#0f766e', '#1e3a8a', '#facc15', '#000000', '#ffffff']);

    it('takes a hex\'s chroma, so a grey gives a grey ramp', function () {
        expect(Ramp::fromHex('#6b7280')[600][1])->toBeLessThan(0.04)
            ->and(Ramp::fromHex('#808080')[600][1])->toBe(0.0)
            ->and(Ramp::fromHex('#d946ef')[600][1])->toBeGreaterThan(0.2);
    });

    it('names the hues that read as a status', function () {
        expect(Ramp::reservedMeaning(27.3))->toBe('danger')
            ->and(Ramp::reservedMeaning(0.6))->toBe('danger')
            ->and(Ramp::reservedMeaning(58.3))->toBe('warning')
            ->and(Ramp::reservedMeaning(149.2))->toBe('success')
            ->and(Ramp::reservedMeaning(262.9))->toBe('info')
            ->and(Ramp::reservedMeaning(312.6))->toBeNull()
            ->and(Ramp::reservedMeaning(184.7))->toBeNull();
    });

    it('keeps every step\'s contrast with white in a blend, at any hue and strength', function (float $hue, float $strength) {
        $ramp = Ramp::blend($hue, $strength);

        foreach (Ramp::DEFAULT as $step => $default) {
            expect(abs(Ramp::contrast($ramp[$step], '#ffffff') - Ramp::contrast($default, '#ffffff')))
                ->toBeLessThan(0.08, "step {$step} at {$hue}° and {$strength}");
        }
    })->with(range(0, 330, 30))->with([Ramp::LIGHT_STRENGTH, Ramp::DARK_STRENGTH]);

    it('blends from calm toward the gamut\'s limit, so a stronger blend has more chroma', function () {
        expect(Ramp::blend(242, Ramp::LIGHT_STRENGTH)[600][1])->toBeGreaterThan(Ramp::blend(242, Ramp::DARK_STRENGTH)[600][1])
            ->and(Ramp::blend(242, 0.0)[600][1])->toBe(round(Ramp::DEFAULT[600][1] * Ramp::CALM, 3))
            ->and(Ramp::blend(307, Ramp::LIGHT_STRENGTH)[600][1])->toBeGreaterThan(Ramp::blend(197, Ramp::LIGHT_STRENGTH)[600][1]);
    });

    it('darkens the steps from 400 down by whole steps', function () {
        $red = Ramp::blend(10, Ramp::LIGHT_STRENGTH, 2);

        expect(Ramp::contrast($red[600], '#ffffff'))->toBeGreaterThan(Ramp::contrast(Ramp::DEFAULT[800], '#ffffff') - 0.1)
            ->and(Ramp::contrast($red[300], '#ffffff'))->toBeLessThan(Ramp::contrast(Ramp::DEFAULT[300], '#ffffff') + 0.05);
    });

    it('builds a grey ramp, darker from 400 down with a factor', function () {
        expect(Ramp::grey()[600][1])->toBe(0.0)
            ->and(Ramp::hex(Ramp::grey(0.22)[600]))->toBe('#333333')
            ->and(abs(Ramp::contrast(Ramp::grey()[600], '#ffffff') - Ramp::contrast(Ramp::DEFAULT[600], '#ffffff')))->toBeLessThan(0.08);
    });

    it('rejects anything but a hex colour', function (string $value) {
        Ramp::normalizeHex($value);
    })->with(['red', '#12345', '#ggg', '#fff;}body{display:none', ''])->throws(InvalidArgumentException::class);
});

describe('the library', function () {
    it('keeps nebula as the compiled default accent', function () {
        $theme = (string) file_get_contents(__DIR__ . '/../resources/css/themes/starstrux.css');

        foreach (Branding::accentRamp('nebula') as $step => $oklch) {
            expect($theme)->toContain("--color-accent-{$step}: " . Ramp::css($oklch) . ';');
        }
    });

    it('places each named colour beside the status colours, not on them', function () {
        // The status colours' own hues: danger's rose and red, warning's amber and yellow, success, info
        $status = [17.6, 27.3, 58.3, 86.0, 168.0, 257.0];

        foreach (Branding::LIBRARY as $name => $entry) {
            if (! isset($entry['hue'])) {
                continue;
            }
            $nearest = min(array_map(fn (float $h): float => min(abs($entry['hue'] - $h), 360 - abs($entry['hue'] - $h)), $status));
            expect($nearest)->toBeGreaterThanOrEqual(7.0, $name);
        }
    });

    it('builds each named colour as chosen', function (string $name, string $light600, ?string $dark450) {
        expect(Ramp::hex(Branding::accentRamp($name)[600]))->toBe($light600)
            ->and(($dark = Branding::accentDarkRamp($name)) === null ? null : Ramp::hex($dark[450]))->toBe($dark450);
    })->with([
        ['pink', '#C32799', '#E164B8'],
        ['red', '#9A013C', '#EA6681'],
        ['orange', '#BA4A19', '#E76E3E'],
        ['green', '#177E45', '#3FA465'],
        ['teal', '#037A7C', '#31A0A3'],
        ['blue', '#1373AC', '#3C98D7'],
        ['violet', '#774CEE', '#9484E9'],
        ['purple', '#9E32E7', '#B277E7'],
        ['gray', '#333333', '#FAFAFA'],
        ['nebula', '#B002ED', null],
    ]);

    it('gives the gray dark text and marks on its light dark-mode fills', function () {
        $vars = Branding::onAccentDark('gray');

        expect($vars['--text-on-accent'])->toBe('oklch(0.180 0.000 0.0)')
            ->and($vars['--on-accent-check'])->toContain("fill='%23121212'")
            ->and($vars['--on-accent-dash'])->toContain("stroke='%23121212'")
            ->and(Branding::onAccentDark('blue'))->toBe([])
            ->and(Branding::onAccentDark('#123456'))->toBe([]);
    });

    it('keeps the names from before the set, at their old colours, in both modes', function () {
        expect(Branding::accentRamp('indigo'))->toBe(Ramp::atHue(276.966, 0.262 / Ramp::DEFAULT[600][1]))
            ->and(Branding::accentDarkRamp('indigo'))->toBeNull()
            ->and(Branding::accentDarkRamp('#0e7490'))->toBeNull();
    });
});

describe('Branding settings', function () {
    it('applies nothing over the compiled theme until config sets a colour', function () {
        expect(Branding::settings())->toBe(['accent' => null, 'brand' => null])
            ->and(Branding::css())->toBeNull()
            ->and(trim($this->render('<x-strux::theme.style />')))->toBe('');
    });

    it('takes the publisher\'s colours, then the current organization\'s over them', function () {
        config([
            'starstrux.theme' => ['accent' => 'indigo', 'brand' => '#4338CA'],
            'starstrux.organizations' => [
                'acme' => ['theme' => ['accent' => 'teal']],
                'globex' => ['theme' => ['accent' => '#0e7490', 'brand' => '#0E7490']],
            ],
        ]);

        expect(Branding::settings())->toBe(['accent' => 'indigo', 'brand' => '#4338CA']);

        config(['starstrux.organization' => 'acme']);
        expect(Branding::settings())->toBe(['accent' => 'teal', 'brand' => '#4338CA']);

        config(['starstrux.organization' => 'globex']);
        expect(Branding::settings())->toBe(['accent' => '#0e7490', 'brand' => '#0E7490']);

        config(['starstrux.organization' => 'unknown']);
        expect(Branding::settings())->toBe(['accent' => 'indigo', 'brand' => '#4338CA']);
    });

    it('prints the 13 accent steps, a named colour\'s 13 dark-mode steps and the brand colours in a nonced style tag', function () {
        config(['starstrux.theme' => ['accent' => 'teal', 'brand' => '#0F766E']]);

        $html = trim($this->render('<x-strux::theme.style />'));

        expect($html)->toStartWith('<style nonce="test-nonce">:root{--color-accent-50:oklch(')
            ->toContain('--color-accent-600:oklch(', '--color-accent-950:oklch(')
            ->toContain('--color-brand:#0f766e;', '--color-brand-strong:oklch(', '--color-brand-bright:oklch(')
            ->toMatch('/\}\.dark\{--color-accent-50:oklch\([^}]*--color-accent-950:oklch\([^}]*\}<\/style>$/')
            ->and(substr_count($html, '--color-accent-'))->toBe(26);
    });

    it('prints no dark-mode rule for a hex colour', function () {
        config(['starstrux.theme' => ['accent' => '#0e7490']]);

        expect(Branding::css())->toStartWith(':root{--color-accent-50:')->not->toContain('.dark{');
    });

    it('skips a colour it can\'t read, and keeps the rest', function () {
        config(['starstrux.theme' => ['accent' => 'mauve', 'brand' => '#0F766E']]);

        expect(Branding::css())->toBe(Branding::rule(Branding::variables(['accent' => null, 'brand' => '#0F766E'])));
    });

    it('never copies a config value into the CSS', function () {
        config(['starstrux.theme' => ['accent' => '#fff;}body{display:none', 'brand' => 'red}']]);

        expect(Branding::css())->toBeNull();
    });

    it('is included by every layout, after the stylesheet', function (string $layout) {
        $blade = (string) file_get_contents(__DIR__ . "/../resources/views/components/layouts/{$layout}");

        expect(strpos($blade, '<x-strux::theme.style />'))->toBeGreaterThan(strpos($blade, "@vite(['resources/css/app.css'"));
    })->with(['app/index.blade.php', 'guest.blade.php', 'error/index.blade.php']);
});

describe('generated themes', function () {
    it('keep every contrast target, in both modes', function (string $accent) {
        $settings = ['accent' => $accent, 'brand' => null];
        $theme = themedWith(Branding::variables($settings), Branding::darkVariables($settings));

        foreach (['light', 'dark'] as $mode) {
            expect($theme->contrast($mode, '--primary-foreground', '--primary'))->toBeGreaterThanOrEqual(4.5, "{$accent} {$mode}: label on the primary button")
                ->and($theme->contrast($mode, '--text-on-accent', '--control-checked'))->toBeGreaterThanOrEqual(3.0, "{$accent} {$mode}: a checkmark on its fill")
                ->and($theme->contrast($mode, '--border-focus', '--bg-field'))->toBeGreaterThanOrEqual(3.0, "{$accent} {$mode}: focus ring")
                ->and($theme->contrast($mode, '--primary', '--bg-base'))->toBeGreaterThanOrEqual(4.5, "{$accent} {$mode}: accent text");
        }
    })->with([...array_keys(Branding::LIBRARY), ...array_keys(Branding::DEPRECATED), '#e11d48', '#ea580c', '#ca8a04', '#16a34a', '#0284c7', '#2563eb', '#6b7280', '#000000', '#ffffff']);

    it('keep brand text readable whatever the logo colour', function (string $brand) {
        $theme = themedWith(Branding::variables(['accent' => null, 'brand' => $brand]));

        expect($theme->contrast('light', '--color-brand-strong', '--bg-base'))->toBeGreaterThanOrEqual(4.5, "{$brand} light")
            ->and($theme->contrast('dark', '--color-brand-bright', '--bg-base'))->toBeGreaterThanOrEqual(4.5, "{$brand} dark");
    })->with(['#d946ef', '#0f766e', '#1e3a8a', '#facc15', '#fef9c3', '#000000', '#ffffff', 'teal']);

    it('keep the default theme\'s brand text readable too', function () {
        $theme = themedWith([]);

        expect($theme->contrast('light', '--color-brand-strong', '--bg-base'))->toBeGreaterThanOrEqual(4.5)
            ->and($theme->contrast('dark', '--color-brand-bright', '--bg-base'))->toBeGreaterThanOrEqual(4.5);
    });
});

describe('strux:theme', function () {
    it('lists each theme and passes when every colour reads', function () {
        config([
            'starstrux.theme' => ['accent' => 'violet'],
            'starstrux.organizations' => ['acme' => ['theme' => ['accent' => '#2563eb', 'brand' => '#1E3A8A']]],
        ]);

        $this->artisan('strux:theme')
            ->expectsOutputToContain('violet → #774CEE')
            ->expectsOutputToContain('Hue 263° reads as info')
            ->assertSuccessful();
    });

    it('fails on a colour pages would skip', function () {
        config(['starstrux.organizations' => ['acme' => ['theme' => ['accent' => 'mauve']]]]);

        $this->artisan('strux:theme')->expectsOutputToContain('Unknown colour "mauve"')->assertFailed();
    });

    it('names the colour that replaces a name from before the set', function () {
        config(['starstrux.theme' => ['accent' => 'indigo']]);

        $this->artisan('strux:theme')->expectsOutputToContain('"indigo" is from before the named set: use violet.')->assertSuccessful();
    });

    it('prints a named colour\'s dark-mode rule with --css', function () {
        config(['starstrux.theme' => ['accent' => 'blue']]);

        $this->artisan('strux:theme --css')->expectsOutputToContain('}.dark{--color-accent-50:oklch(')->assertSuccessful();
    });

    it('prints the CSS with --css', function () {
        config(['starstrux.theme' => ['brand' => '#0F766E']]);

        $this->artisan('strux:theme --css')->expectsOutputToContain(':root{--color-brand:#0f766e;')->assertSuccessful();
    });
});
